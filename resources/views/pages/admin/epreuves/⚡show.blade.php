<?php

use App\Models\Jiri;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use App\Models\Attendance;
use App\Enums\EnumsAttendanceRole;
use Illuminate\Support\Str;
use App\Mail\Invitation;
use Illuminate\Support\Facades\Mail;

new #[Layout('layouts::admin')] class extends Component {

    public Jiri $jiri;
    public string $studentSearch = '';
    public string $evaluatorSearch = '';
    public string $assignmentSearch = '';

    public function mount(Jiri $jiri): void
    {
        $this->jiri = $jiri;
    }

    #[On('contact-added')]
    #[On('contact-removed')]
    #[On('assignment-added')]
    #[On('assignment-removed')]
    #[On('assignment-updated')]
    public function refreshJiri(): void
    {
        $this->jiri->refresh();
        $this->jiri->unsetRelations();

        unset($this->evaluated, $this->evaluators, $this->projects, $this->isParticipating);
    }

    #[Computed]
    public function evaluated()
    {
        return $this->jiri
            ->evaluated()
            ->when($this->studentSearch, function ($query) {
                $query->where(function ($query) {
                    $query
                        ->where('firstname', 'like', '%' . $this->studentSearch . '%')
                        ->orWhere('lastname', 'like', '%' . $this->studentSearch . '%')
                        ->orWhere('email', 'like', '%' . $this->studentSearch . '%');
                });
            })
            ->get();
    }

    #[Computed]
    public function evaluators()
    {
        return $this->jiri
            ->evaluators()
            ->when($this->evaluatorSearch, function ($query) {
                $query->where(function ($query) {
                    $query
                        ->where('firstname', 'like', '%' . $this->evaluatorSearch . '%')
                        ->orWhere('lastname', 'like', '%' . $this->evaluatorSearch . '%')
                        ->orWhere('email', 'like', '%' . $this->evaluatorSearch . '%');
                });
            })
            ->get();
    }

    #[Computed]
    public function projects()
    {
        return $this->jiri
            ->projects()
            ->when($this->assignmentSearch, function ($query) {
                $query->where(function ($query) {
                    $query
                        ->where('name', 'like', '%' . $this->assignmentSearch . '%')
                        ->orWhere('description', 'like', '%' . $this->assignmentSearch . '%');
                });
            })
            ->get();
    }

    public function sendInvitations(): void
    {
        // On recup le jiri en question
        $jiri = auth()->user()->jiris()->findOrFail($this->jiri->id);
        abort_unless(in_array($jiri->status, ['upcoming', 'ongoing']), 403);

        //on recup les evaluateurs du jiri en questoins
        $attendances = Attendance::query()
            ->with('contact')
            ->where('jiri_id', $jiri->id)
            ->where('role', EnumsAttendanceRole::Evaluator->value)
            ->get();

        //si pas d'évaluateurs, on envoie pas
        if ($attendances->isEmpty()) {
            $this->dispatch('toast', message: 'Aucun évaluateur à inviter.', type: 'error');
            return;
        }

        // ici on y ajoute un token  a chaque evaluateur
        try {
            foreach ($attendances as $attendance) {
                $token = $attendance->token ?? (string) Str::uuid();

                Attendance::query()
                    ->where('jiri_id', $attendance->jiri_id)
                    ->where('contact_id', $attendance->contact_id)
                    ->where('role', EnumsAttendanceRole::Evaluator->value)
                    ->update([
                        'token' => $token,
                    ]);

                Mail::to($attendance->contact->email)
                    ->queue(new Invitation(
                        $jiri,
                        $attendance->contact,
                        $token
                    ));
            }

            auth()->user()->jiris()
                ->whereKey($jiri->id)
                ->where('status', 'upcoming')
                ->update(['status' => 'ongoing']);

            $this->jiri->refresh();

            $this->dispatch(
                'toast',
                message: 'Les invitations ont bien été envoyées.',
                type: 'success'
            );

        } catch (\Exception $exception) {
            report($exception);

            $this->dispatch(
                'toast',
                message: 'Une erreur est survenue pendant l’envoi.',
                type: 'error'
            );
        }
    }

    public function pause(): void
    {
        $jiri = auth()->user()->jiris()->findOrFail($this->jiri->id);
        abort_unless($jiri->status === 'ongoing', 403);
        $jiri->update(['status' => 'paused']);
        $this->jiri->refresh();
        $this->dispatch('toast', message: 'L’épreuve a été mise en pause.', type: 'success');
    }

    public function resume(): void
    {
        $jiri = auth()->user()->jiris()->findOrFail($this->jiri->id);
        abort_unless($jiri->status === 'paused', 403);
        $jiri->update(['status' => 'ongoing']);
        $this->jiri->refresh();
        $this->dispatch('toast', message: 'L’épreuve a repris.', type: 'success');
    }

    public function finish(): void
    {
        $jiri = auth()->user()->jiris()->findOrFail($this->jiri->id);
        abort_unless(in_array($jiri->status, ['ongoing', 'paused']), 403);
        $jiri->update(['status' => 'finished']);
        $this->jiri->refresh();
        $this->dispatch('toast', message: 'L’épreuve a été clôturée.', type: 'success');
    }

    #[Computed]
    public function isParticipating(): bool
    {
        return $this->jiri->evaluators()
            ->whereKey(auth()->user()->contact_id)
            ->exists();
    }

    public function joinEvaluation(): void
    {
        $user = auth()->user();
        $jiri = $user->jiris()->findOrFail($this->jiri->id);
        $contact = $user->contact;

        // Associer le contact personnel pour les anciens comptes
        if (!$contact) {
            $contact = $user->contacts()->where('email', $user->email)->first();

            if (!$contact) {
                $this->dispatch('toast', message: __('validation.personal_contact_required'), type: 'error');
                return;
            }

            $user->update(['contact_id' => $contact->id,]);
        }

        if ($jiri->evaluated()->whereKey($contact->id)->exists()) {
            $this->dispatch('toast', message: __('validation.owner_already_evaluated'), type: 'error');
            return;
        }

        if (!$jiri->evaluators()->whereKey($contact->id)->exists()) {
            $jiri->contacts()->attach($contact->id, [
                'role' => EnumsAttendanceRole::Evaluator->value,
                'token' => (string) Str::uuid(),
            ]);
        }

        $this->refreshJiri();
        $this->dispatch('toast', message: __('text.evaluator_joined'), type: 'success');
    }

    #[Computed]
    public function evaluations()
    {
        return DB::table('scores')
            ->join('implementations', 'implementations.id', '=', 'scores.implementation_id')
            ->join('assignments', 'assignments.id', '=', 'implementations.assignment_id')
            ->where('assignments.jiri_id', $this->jiri->id)
            ->whereIn('scores.evaluator_id', $this->jiri->evaluators()->pluck('contacts.id'))
            ->whereIn('implementations.contact_id', $this->jiri->evaluated()->pluck('contacts.id'))
            ->whereNotNull('scores.score')
            ->select('scores.evaluator_id', 'implementations.contact_id')
            ->distinct()
            ->get();
    }

    #[Computed]
    public function evaluatedCountByEvaluator()
    {
        return $this->evaluations->countBy('evaluator_id');
    }

    #[Computed]
    public function evaluatorCountByEvaluated()
    {
        return $this->evaluations->countBy('contact_id');
    }

    #[Computed]
    public function studentCount(): int
    {
        return $this->jiri->evaluated()->count();
    }

    #[Computed]
    public function evaluatorCount(): int
    {
        return $this->jiri->evaluators()->count();
    }
};

?>

<div>
    <div class="flex flex-col gap-6 pb-12 md:flex-row md:items-center md:justify-between md:pb-16 lg:pb-20">
        <div>
            <h1 class="text-3xl font-semibold md:text-4xl">{{ $jiri->name }}</h1>
        </div>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">

            @if(in_array($jiri->status, ['upcoming', 'ongoing']))
                <button type="button" wire:click="sendInvitations" wire:loading.attr="disabled" wire:target="sendInvitations" title="{{ __('actions.send_invitation') }}" class="btn-sec disabled:cursor-not-allowed disabled:opacity-50">
                    <span wire:loading.remove wire:target="sendInvitations">{{ __('actions.send_invitation') }}</span>
                    <span wire:loading wire:target="sendInvitations">{{__('actions.sending')}}</span>
                </button>
            @endif

            @if($jiri->status === 'ongoing')
                <button type="button" wire:click="pause" class="btn-sec" title="Mettre l'épreuve en pause">{{__('actions.pause_jiri')}}</button>
            @elseif($jiri->status === 'paused')
                <button type="button" wire:click="resume" class="btn-main" title="Reprendre l'épreuve">{{__('actions.continue_jiri')}}</button>
            @endif

            @if(in_array($jiri->status, ['ongoing', 'paused']))
                <button type="button" wire:click="finish" wire:confirm="Voulez-vous vraiment clôturer cette épreuve ? Cette action est définitive." class="btn-main" title="Clôturer l'épreuve">{{__('actions.finish_jiri')}}</button>
            @endif

            @if ($jiri->status === 'ongoing' && !$this->isParticipating)
                <button type="button" wire:click="joinEvaluation" wire:loading.attr="disabled" class="btn-main">{{ __('actions.participate_evaluation') }}</button>
            @endif

        </div>
    </div>

    <section class="pb-14 md:pb-16 lg:pb-20">
        <div class="flex flex-col gap-4 mb-6 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold md:text-3xl">{{ __('title.students_list') }}</h2>
                <p class="mt-1 text-sm text-text-light">{{ $this->evaluated->count() }} @choice('text.student_count', $this->evaluated)</p>
            </div>

            <div class="flex items-center gap-3 md:w-auto">
                <div class="min-w-0 flex-1 md:w-80 md:flex-none">
                    <x-generic.table.table-filter.search-input
                        id="student-search"
                        placeholder="Rechercher un évalué..."
                        wire:model.live.debounce.300ms="studentSearch"
                    />
                </div>
                <button type="button" @click="$dispatch('open-add-student')" class="btn-main shrink-0">
                    <span class="sm:hidden">+</span>
                    <span class="hidden sm:inline">{{ __('actions.add_student') }}</span>
                </button>
            </div>
        </div>
        <livewire:modals.epreuves.students.add-student :jiri-id="$jiri->id" />

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 xl:gap-6">
            @forelse ($this->evaluated as $student)
                <x-admin.students.card
                    :id="$student->id"
                    image="{{ asset('storage/cat3.jpg') }}"
                    :contact="$student->firstname . ' ' . $student->lastname"
                    :seen_count="$this->evaluatorCountByEvaluated->get($student->id, 0)"
                    :seen_total="$this->evaluatorCount"
                    seen_type="évaluateurs"
                    :href="route('students.index', ['jiri' => $jiri, 'student' => $student])"
                    :jiri-id="$jiri->id"
                    role="evaluated"
                />
            @empty
                <div class="col-span-full rounded-2xl border border-neutral-200 p-6 text-center text-text-light">
                    {{__('unavailable.student_notfound')}}
                </div>
            @endforelse
        </div>
        <livewire:modals.implementations.edit-implementation :jiri-id="$jiri->id" />
    </section>

    <section class="pb-14 md:pb-16 lg:pb-20">
        <div class="flex flex-col gap-4 mb-6 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold md:text-3xl">{{ __('title.evaluators_list') }}</h2>
                <p class="mt-1 text-sm text-text-light">{{ $this->evaluators->count() }} @choice('text.evaluator_count', $this->evaluators)</p>
            </div>

            <div class="flex items-center gap-3 md:w-auto">
                <div class="min-w-0 flex-1 md:w-80 md:flex-none">
                    <x-generic.table.table-filter.search-input
                        id="evaluator-search"
                        placeholder="Rechercher un évaluateur..."
                        wire:model.live.debounce.300ms="evaluatorSearch"
                    />
                </div>
                <button type="button" @click="$dispatch('open-add-evaluator')" class="btn-main shrink-0">
                    <span class="sm:hidden">+</span>
                    <span class="hidden sm:inline">{{ __('actions.add_evaluator') }}</span>
                </button>
            </div>
        </div>
        <livewire:modals.epreuves.evaluators.add-evaluator :jiri-id="$jiri->id" />

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 xl:gap-6">
            @forelse ($this->evaluators as $evaluator)
                <x-admin.students.card
                    :id="$evaluator->id"
                    :image="$evaluator->image"
                    :contact="$evaluator->firstname . ' ' . $evaluator->lastname"
                    :is-owner="$evaluator->id === auth()->user()->contact_id"
                    :seen_count="$this->evaluatedCountByEvaluator->get($evaluator->id, 0)"
                    :seen_total="$this->studentCount"
                    seen_type="élèves"
                    :href="route('evaluators.index', ['jiri' => $jiri, 'evaluator' => $evaluator])"
                    :jiri-id="$jiri->id"
                    role="evaluator"
                />
            @empty
                <div class="col-span-full rounded-2xl border border-neutral-200 p-6 text-center text-text-light">
                    {{__('unavailable.evaluator_notfound')}}
                </div>
            @endforelse
        </div>
    </section>

    <section class="pb-14 md:pb-16 lg:pb-20">
        <div class="flex flex-col gap-4 mb-6 md:flex-row md:items-center md:justify-between">
            <div>
                <div class="flex items-center gap-3">
                    <h2 class="text-2xl font-semibold md:text-3xl">{{ __('title.assignment_list') }}</h2>
                </div>
                <p class="mt-1 text-sm text-text-light">{{ $this->projects->count() }} @choice('text.assignment_count', $this->projects)</p>
            </div>

            <div class="flex items-center gap-3 md:w-auto">
                <div class="min-w-0 flex-1 md:w-80 md:flex-none">
                    <x-generic.table.table-filter.search-input
                        id="assignment-search"
                        placeholder="Rechercher un devoir..."
                        wire:model.live.debounce.300ms="assignmentSearch"
                    />
                </div>

                <button type="button" @click="$dispatch('open-add-assignment')" class="btn-main shrink-0">
                    <span class="sm:hidden">+</span>
                    <span class="hidden sm:inline">{{ __('actions.add_project') }}</span>
                </button>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3 xl:gap-6">
            @forelse ($this->projects as $project)
                <x-generic.projects.card-project
                    :project="$project"
                    :weighting="$project->pivot->weight"
                    :jiri-id="$jiri->id"
                />
            @empty
                <div class="col-span-full rounded-2xl border border-neutral-200 p-6 text-center text-text-light">
                    {{__('unavailable.assignment_notfound')}}
                </div>
            @endforelse
        </div>
        <livewire:modals.assignments.add-assignment :jiri-id="$jiri->id" />
        <livewire:modals.assignments.edit-assignment :jiri-id="$jiri->id" />
    </section>
</div>
