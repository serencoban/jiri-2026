<?php

use App\Enums\EnumsAttendanceRole;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\Contact;
use App\Models\Evaluation;
use App\Models\Implementation;
use App\Models\Impression;
use App\Models\Jiri;
use App\Models\Score;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

new #[Layout('layouts::evaluators', ['title' => 'Évaluation'])]
class extends Component {

    public Jiri $jiri;
    public Contact $student;
    public Contact $evaluator;
    public string $token;
    public array $scores = [];
    public array $comments = [];
    public $impressionScore = '';
    public $globalComment = '';
    public string $saveStatus = 'draft';

    public function mount(Contact $student): void
    {
        $this->token = request()->query('token', '');

        $attendance = Attendance::query()
            ->where('token', $this->token)
            ->where('role', EnumsAttendanceRole::Evaluator->value)
            ->firstOrFail();

        $this->jiri = $attendance->jiri;
        $this->evaluator = $attendance->contact;
        $this->student = $this->jiri->evaluated()->findOrFail($student->id);

        foreach ($this->assignments as $assignment) {
            $this->scores[$assignment->id] = '';
            $this->comments[$assignment->id] = '';
        }

        foreach ($this->implementations as $implementation) {
            $score = $implementation->scores()
                ->where('evaluator_id', $this->evaluator->id)
                ->first();

            if ($score) {
                $this->scores[$implementation->assignment_id] = $score->score;
                $this->comments[$implementation->assignment_id] = $score->comment;
            }
        }

        $impression = \App\Models\Impression::query()
            ->where('jiri_id', $this->jiri->id)
            ->where('student_id', $this->student->id)
            ->where('evaluator_id', $this->evaluator->id)
            ->first();

        if ($impression) {
            $this->impressionScore = $impression->impression_score;
            $this->globalComment = $impression->comment;
        }

        $this->saveStatus = $this->evaluation?->submitted_at ? 'submitted' : 'draft';
    }

    #[Computed]
    public function implementations()
    {
        return $this->student
            ->implementations()
            ->where('is_excluded', false)
            ->whereHas('assignment', function ($query) {
                $query->where('jiri_id', $this->jiri->id);
            })
            ->get();
    }

    #[Computed]
    public function assignments()
    {
        return Assignment::query()
            ->where('jiri_id', $this->jiri->id)
            ->whereDoesntHave('implementations', function ($query) {
                $query->where('contact_id', $this->student->id)
                    ->where('is_excluded', true);
            })
            ->with('project')
            ->get()
            ->sortBy('project.name');
    }

    #[Computed]
    public function linksByAssignment()
    {
        return $this->implementations->pluck('links', 'assignment_id');
    }

    public function submit(): void
    {
        $attendance = Attendance::query()
            ->where('token', $this->token)
            ->where('role', EnumsAttendanceRole::Evaluator->value)
            ->firstOrFail();

        $jiri = $attendance->jiri;

        abort_unless($jiri->id === $this->jiri->id, 403);

        $student = $jiri->evaluated()->findOrFail($this->student->id);

        $this->validate([
            'scores' => ['array'],
            'scores.*' => ['nullable', 'numeric', 'min:0', 'max:20', 'decimal:0,2'],
            'comments' => ['array'],
            'comments.*' => ['nullable', 'string'],
            'impressionScore' => ['nullable', 'numeric', 'min:0', 'max:20', 'decimal:0,2'],
            'globalComment' => ['nullable', 'string'],
            'saveStatus' => ['required', 'in:draft,submitted'],
        ]);

        DB::transaction(function () use ($jiri, $student, $attendance) {
            $jiri = Jiri::query()->lockForUpdate()->findOrFail($jiri->id);

            foreach ($this->assignments as $assignment) {
                $note = $this->scores[$assignment->id] ?? null;
                $comment = $this->comments[$assignment->id] ?? null;

                $implementation = Implementation::firstOrCreate(
                    [
                        'contact_id' => $student->id,
                        'assignment_id' => $assignment->id,
                    ],
                    [
                        'links' => [],
                    ]
                );

                Score::updateOrCreate(
                    [
                        'implementation_id' => $implementation->id,
                        'evaluator_id' => $attendance->contact_id,
                    ],
                    [
                        'score' => $note === '' ? null : $note,
                        'comment' => $comment === '' ? null : $comment,
                    ]
                );
            }

            Impression::updateOrCreate(
                [
                    'jiri_id' => $jiri->id,
                    'student_id' => $student->id,
                    'evaluator_id' => $attendance->contact_id,
                ],
                [
                    'impression_score' => $this->impressionScore === '' ? null : $this->impressionScore,
                    'comment' => $this->globalComment === '' ? null : $this->globalComment,
                ]
            );

            Evaluation::updateOrCreate(
                [
                    'jiri_id' => $jiri->id,
                    'student_id' => $student->id,
                    'evaluator_id' => $attendance->contact_id,
                ],
                [
                    'submitted_at' => $this->saveStatus === 'submitted' ? now() : null,
                ]
            );
        });

        unset($this->evaluation);
        $this->dispatch('toast', message: __('text.evaluation_saved'), type: 'success');
    }

    #[Computed]
    public function impression()
    {
        return Impression::query()
            ->where('jiri_id', $this->jiri->id)
            ->where('student_id', $this->student->id)
            ->where('evaluator_id', $this->evaluator->id)
            ->first();
    }

    #[Computed]
    public function evaluation()
    {
        return Evaluation::query()
            ->where('jiri_id', $this->jiri->id)
            ->where('student_id', $this->student->id)
            ->where('evaluator_id', $this->evaluator->id)
            ->first();
    }
};

?>

<div class="space-y-6">
    <div class="pb-2">
        <h1 class="text-2xl font-semibold sm:text-3xl lg:text-4xl">{{ __('title.student_evaluation') }} {{ $student->firstname }} {{ $student->lastname }}</h1>
    </div>

    <section>
        <h2 class="sr-only">{{ __('title.students_projects') }}</h2>
        <div x-data="{ selectedTab: '{{ $this->assignments->pluck('id')->first() }}' }" class="w-full min-w-0">
            <div class="overflow-x-auto">
                <x-generic.projects.projects-tab :tabs="$this->assignments->pluck('project.name', 'id')"/>
            </div>
            <div class="rounded-b-2xl border border-t-0 border-neutral-200 bg-white p-4 sm:p-6 lg:p-8">
                @forelse ($this->assignments as $assignment)
                    <div x-cloak x-show="selectedTab === '{{ $assignment->id }}'" role="tabpanel">
                        <x-evaluation.students.tabpannel :assignment="$assignment" :links="$this->linksByAssignment->get($assignment->id, [])"/>
                    </div>
                @empty
                    <p class="text-sm text-text-light">{{ __('unavailable.assignment_notfound') }}
                    </p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-neutral-200 bg-white p-5 sm:p-6 lg:p-8">
        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,2fr)] lg:gap-10">
            <div class="flex flex-col gap-4">
                <div>
                    <h2 class="text-xl font-semibold sm:text-2xl">{{__('title.impression_title')}}</h2>
                    <p class="mt-2 text-sm leading-6 text-text-light">{{__('text.impression_desc')}}</p>
                </div>
                <div>
                    <label for="impression-score" class="mb-2 block text-sm font-medium text-text-light">{{__('title.general_note')}}</label>
                    <div class="flex items-center gap-2">
                        <input type="number" wire:model="impressionScore" id="impression-score" name="impression_score" min="0" max="20" step="0.01" placeholder="0" class="h-12 w-28 rounded-xl border border-neutral-200 px-4 text-2xl font-semibold outline-none transition focus:border-main-red focus:ring-2 focus:ring-main-red/10">
                        <span class="text-3xl font-semibold text-main-red">/20</span>
                    </div>
                </div>
            </div>
            <div class="flex flex-col gap-3 pt-5 lg:pl-10 lg:pt-0">
                <label for="global-comment" class="text-base font-semibold">{{__('text.general_com')}}<span class="text-sm font-normal text-text-light">{{__('text.optional')}}</span></label>
                <textarea wire:model="globalComment" name="global_comment" id="global-comment" rows="6" class="w-full flex-1 resize-y rounded-xl border border-neutral-200 bg-light-white px-4 py-3 text-sm outline-none transition placeholder:text-neutral-400 focus:border-main-red focus:ring-2 focus:ring-main-red/10" placeholder="Votre appréciation générale de l'étudiant..."></textarea>
            </div>
        </div>
    </section>
    <section class="rounded-2xl border border-neutral-200 bg-white p-5 sm:p-6">
        <h2 class="text-xl font-semibold">{{__('title.save_jiri')}}</h2>
        <div class="mt-5 grid gap-3 md:grid-cols-2">
            <label for="private-save" class="flex cursor-pointer items-start gap-3 rounded-xl border border-neutral-200 p-4 transition hover:bg-light-white has-[:checked]:border-main-red has-[:checked]:bg-red-50">
                <input type="radio" wire:model="saveStatus" name="save" id="private-save" value="draft" class="mt-1 accent-main-red">
                <div>
                    <span class="block font-medium">{{__('title.draft_jiri')}}</span>
                    <p class="mt-1 text-sm leading-6 text-text-light">{{__('text.jiri_draft_desc')}}</p>
                </div>
            </label>
            <label for="public-save" class="flex cursor-pointer items-start gap-3 rounded-xl border border-neutral-200 p-4 transition hover:bg-light-white has-[:checked]:border-main-red has-[:checked]:bg-red-50">
                <input type="radio" wire:model="saveStatus" name="save" id="public-save" value="submitted" class="mt-1 accent-main-red">
                <div>
                    <span class="block font-medium">{{__('title.send_jiri')}}</span>
                    <p class="mt-1 text-sm leading-6 text-text-light">{{__('text.jiri_send_desc')}}</p>
                </div>
            </label>
        </div>
        <div class="mt-5 flex justify-end">
            <button type="button" wire:click="submit" class="btn-main">{{ __('actions.save') }}</button>
        </div>
    </section>
</div>
