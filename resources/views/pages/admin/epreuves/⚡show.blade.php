<?php

use App\Models\Attendance;
use App\Models\Jiri;
use App\Models\Evaluation;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use App\Enums\EnumsAttendanceRole;
use App\Mail\Invitation;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

new #[Layout('layouts::admin')] class extends Component {

    public Jiri $jiri;
    public string $studentSearch = '';
    public string $evaluatorSearch = '';
    public string $assignmentSearch = '';

    public function mount(Jiri $jiri): void
    {
        Gate::authorize('view', $jiri);
        $this->jiri = $jiri;
    }

    #[On('contact-added')]
    #[On('contact-removed')]
    #[On('assignment-added')]
    #[On('assignment-removed')]
    #[On('assignment-updated')]
    public function refreshJiri(): void
    {
        Gate::authorize('view', $this->jiri);
        $this->jiri->refresh();
        $this->jiri->unsetRelations();
        unset($this->evaluated, $this->evaluators, $this->projects, $this->evaluations, $this->evaluatedCountByEvaluator, $this->evaluatorCountByEvaluated, $this->studentCount, $this->evaluatorCount);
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
        $jiri = Jiri::findOrFail($this->jiri->id);
        Gate::authorize('update', $jiri);
        abort_unless(in_array($jiri->status, ['upcoming', 'ongoing']), 403);

        // On récupère les évaluateurs du jiri
        $attendances = Attendance::query()
            ->with('contact')
            ->where('jiri_id', $jiri->id)
            ->where('role', EnumsAttendanceRole::Evaluator->value)
            ->get();

        // Si pas d'évaluateurs, on n'envoie pas
        if ($attendances->isEmpty()) {
            $this->dispatch('toast', message: 'Aucun évaluateur à inviter.', type: 'error');
            return;
        }

        // On ajoute un token à chaque évaluateur
        foreach ($attendances as $attendance) {
            $token = $attendance->token ?? (string) Str::uuid();

            Attendance::query()
                ->where('jiri_id', $attendance->jiri_id)
                ->where('contact_id', $attendance->contact_id)
                ->where('role', EnumsAttendanceRole::Evaluator->value)
                ->update(['token' => $token]);

            Mail::to($attendance->contact->email)
                ->queue(new Invitation(
                    $jiri,
                    $attendance->contact,
                    $token
                ));
        }

        if ($jiri->status === 'upcoming') {
            $jiri->update(['status' => 'ongoing']);
        }

        $this->jiri->refresh();
        $this->dispatch('toast', message: 'Les invitations ont été mises en file d’attente.', type: 'success');
    }

    public function pause(): void
    {
        Gate::authorize('update', $this->jiri);

        $updated = Jiri::query()
            ->whereKey($this->jiri->id)
            ->where('status', 'ongoing')
            ->update(['status' => 'paused']);

        abort_unless($updated, 403);
        $this->refreshJiri();
        $this->dispatch('toast', message: 'L’épreuve a été mise en pause.', type: 'success');
    }

    public function resume(): void
    {
        Gate::authorize('update', $this->jiri);

        $updated = Jiri::query()
            ->whereKey($this->jiri->id)
            ->where('status', 'paused')
            ->update(['status' => 'ongoing']);

        abort_unless($updated, 403);
        $this->refreshJiri();
        $this->dispatch('toast', message: 'L’épreuve a repris.', type: 'success');
    }

    public function finish(): void
    {
        DB::transaction(function () {
            $jiri = Jiri::query()
                ->lockForUpdate()
                ->findOrFail($this->jiri->id);

            Gate::authorize('update', $jiri);
            abort_unless(in_array($jiri->status, ['ongoing', 'paused']), 403);
            Evaluation::query()
                ->where('jiri_id', $jiri->id)
                ->whereNull('submitted_at')
                ->update(['submitted_at' => now()]);

            $jiri->update(['status' => 'finished']);
        });

        $this->refreshJiri();
        $this->dispatch('toast', message: 'L’épreuve a été clôturée.', type: 'success');
    }



    #[Computed]
    public function evaluations()
    {
        return Evaluation::query()
            ->where('jiri_id', $this->jiri->id)
            ->whereNotNull('submitted_at')
            ->whereIn('evaluator_id', $this->jiri->evaluators()->pluck('contacts.id'))
            ->whereIn('student_id', $this->jiri->evaluated()->pluck('contacts.id'))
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
        return $this->evaluations->countBy('student_id');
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
    <div class="flex flex-col gap-6 pb-12 md:flex-row md:items-center md:justify-between md:pb-16">
        <div>
            <div class="text-xs">
                <x-generic.btn.status :status="$jiri->status" />
            </div>
            <h1 class="text-3xl font-semibold md:text-4xl">{{ $jiri->name }}</h1>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            @if ($jiri->status === 'upcoming')
                <button type="button" wire:click="sendInvitations" wire:loading.attr="disabled" wire:target="sendInvitations" class="btn-main">
                    <span wire:loading.remove wire:target="sendInvitations">{{ __('actions.send_invitation') }}</span><span wire:loading wire:target="sendInvitations">{{ __('actions.sending') }}</span>
                </button>
            @elseif ($jiri->status === 'ongoing')
                <button type="button" wire:click="pause" class="btn-sec">{{ __('actions.pause_jiri') }}</button>
            @elseif ($jiri->status === 'paused')
                <button type="button" wire:click="resume" class="btn-main">{{ __('actions.continue_jiri') }}</button>
            @endif
            @if (in_array($jiri->status, ['ongoing', 'paused']))
                <div class="relative"
                     x-data="{ open: false }"
                     @click.outside="open = false"
                     @keydown.escape.window="open = false">
                    <button type="button" @click="open = !open" :aria-expanded="open" title="{{ __('actions.show_actions') }}" aria-label="{{ __('actions.show_actions') }}" class="flex h-11 w-11 items-center justify-center rounded-lg border border-neutral-200 bg-white transition hover:bg-light-white">
                        <x-svg.actions />
                    </button>
                    <div x-cloak
                         x-show="open"
                         x-transition
                         class="absolute right-0 top-full z-50 mt-2 w-64 overflow-hidden rounded-xl border border-neutral-200 bg-white shadow-lg">
                        @if ($jiri->status === 'ongoing')
                            <button type="button" wire:click="sendInvitations" wire:loading.attr="disabled" wire:target="sendInvitations" class="block w-full px-4 py-3 text-left text-sm hover:bg-light-white"><span wire:loading.remove wire:target="sendInvitations">{{ __('actions.send_invitation') }}</span><span wire:loading wire:target="sendInvitations">{{ __('actions.sending') }}</span></button>
                        @endif
                        <button type="button" wire:click="finish" wire:confirm="{{ __('text.confirm_finish_jiri') }}" @click="open = false" class="block w-full px-4 py-3 text-left text-sm font-medium text-main-red hover:bg-red-50">
                            {{ __('actions.finish_jiri') }}
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <section class="pb-14 md:pb-16 lg:pb-20">
        <x-admin.epreuves.section-header
            :title="__('title.students_list')"
            :count="$this->evaluated->count()"
            count-label="text.student_count"
            search-id="student-search"
            search-model="studentSearch"
            :search-placeholder="__('text.search_student')"
            event="open-add-student"
            :button-label="__('actions.add_student')"
        />
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 xl:gap-6">
            @forelse ($this->evaluated as $student)
                <x-admin.students.card
                    :id="$student->id"
                    :image="$student->image"
                    :contact="$student->firstname . ' ' . $student->lastname"
                    :seen_count="$this->evaluatorCountByEvaluated->get($student->id, 0)"
                    :seen_total="$this->evaluatorCount"
                    :seen_type="__('title.evaluators')"
                    :href="route('students.index', ['jiri' => $jiri, 'student' => $student])"
                    :jiri-id="$jiri->id"
                    role="evaluated"
                />
            @empty
                <div class="col-span-full rounded-2xl border border-neutral-200 p-6 text-center text-text-light">
                    {{ __('unavailable.student_notfound') }}
                </div>
            @endforelse
        </div>
        <livewire:modals.epreuves.students.add-student :jiri-id="$jiri->id"/>
        <livewire:modals.implementations.edit-implementation :jiri-id="$jiri->id"/>
        <livewire:modals.implementations.edit-student-assignments :jiri-id="$jiri->id"
        />
    </section>

    <section class="pb-14 md:pb-16 lg:pb-20">
        <x-admin.epreuves.section-header
            :title="__('title.evaluators_list')"
            :count="$this->evaluators->count()"
            count-label="text.evaluator_count"
            search-id="evaluator-search"
            search-model="evaluatorSearch"
            :search-placeholder="__('text.search_evaluator')"
            event="open-add-evaluator"
            :button-label="__('actions.add_evaluator')"
        />
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 xl:gap-6">
            @forelse ($this->evaluators as $evaluator)
                <x-admin.students.card
                    :id="$evaluator->id"
                    :image="$evaluator->image"
                    :contact="$evaluator->firstname . ' ' . $evaluator->lastname"
                    :is-owner="$evaluator->id === auth()->user()->contact_id"
                    :seen_count="$this->evaluatedCountByEvaluator->get($evaluator->id, 0)"
                    :seen_total="$this->studentCount"
                    :seen_type="__('title.evaluated')"
                    :href="route('evaluators.index', ['jiri' => $jiri, 'evaluator' => $evaluator,])"
                    :jiri-id="$jiri->id"
                    role="evaluator"
                />
            @empty
                <div class="col-span-full rounded-2xl border border-neutral-200 p-6 text-center text-text-light">
                    {{ __('unavailable.evaluator_notfound') }}
                </div>
            @endforelse
        </div>
        <livewire:modals.epreuves.evaluators.add-evaluator :jiri-id="$jiri->id"/>
    </section>

    <section class="pb-14 md:pb-16 lg:pb-20">
        <x-admin.epreuves.section-header
            :title="__('title.assignment_list')"
            :count="$this->projects->count()"
            count-label="text.assignment_count"
            search-id="assignment-search"
            search-model="assignmentSearch"
            :search-placeholder="__('text.search_assignment')"
            event="open-add-assignment"
            :button-label="__('actions.add_project')"
        />
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3 xl:gap-6">
            @forelse ($this->projects as $project)
                <x-generic.projects.card-project
                    :project="$project"
                    :weighting="$project->pivot->weight"
                    :jiri-id="$jiri->id"/>
            @empty
                <div class="col-span-full rounded-2xl border border-neutral-200 p-6 text-center text-text-light">{{ __('unavailable.assignment_notfound') }}</div>
            @endforelse
        </div>
        <livewire:modals.assignments.add-assignment :jiri-id="$jiri->id"/>
        <livewire:modals.assignments.edit-assignment :jiri-id="$jiri->id"/>
    </section>
</div>
