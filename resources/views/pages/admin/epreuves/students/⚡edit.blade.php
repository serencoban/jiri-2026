<?php

use App\Models\Assignment;
use App\Models\Contact;
use App\Models\Implementation;
use App\Models\Impression;
use App\Models\Jiri;
use App\Models\Score;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::admin', ['title' => 'Modifier une évaluation'])]
class extends Component {

    public Jiri $jiri;
    public Contact $student;
    public Contact $evaluator;
    public array $scores = [];
    public array $comments = [];
    public $impressionScore = '';
    public $globalComment = '';

    public function mount(Jiri $jiri, Contact $student, Contact $evaluator): void
    {
        $this->jiri = auth()->user()->jiris()->findOrFail($jiri->id);
        $this->student = $this->jiri->evaluated()->findOrFail($student->id);
        $this->evaluator = $this->jiri->evaluators()->findOrFail($evaluator->id);

        abort_unless($this->evaluator->id === auth()->user()->contact_id, 403);
        abort_unless($this->jiri->status === 'ongoing', 403);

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
        $jiri = auth()->user()->jiris()->findOrFail($this->jiri->id);
        $student = $jiri->evaluated()->findOrFail($this->student->id);
        $evaluator = $jiri->evaluators()->findOrFail($this->evaluator->id);

        abort_unless($evaluator->id === auth()->user()->contact_id, 403);
        abort_unless($jiri->status === 'ongoing', 403);

        $this->validate([
            'scores' => ['array'],
            'scores.*' => ['nullable', 'numeric', 'min:0', 'max:20', 'decimal:0,2'],
            'comments' => ['array'],
            'comments.*' => ['nullable', 'string'],
            'impressionScore' => ['nullable', 'numeric', 'min:0', 'max:20', 'decimal:0,2'],
            'globalComment' => ['nullable', 'string'],
        ]);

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
                    'evaluator_id' => $evaluator->id,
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
                'evaluator_id' => $evaluator->id,
            ],
            [
                'impression_score' => $this->impressionScore === '' ? null : $this->impressionScore,
                'comment' => $this->globalComment === '' ? null : $this->globalComment,
            ]
        );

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
};

?>

<div class="space-y-6">
    <div class="pb-2">
        <h1 class="text-2xl font-semibold sm:text-3xl lg:text-4xl">Modifier l'évaluation de {{ $student->firstname }} {{ $student->lastname }}</h1>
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
                    <p class="flex-1 rounded-xl border border-neutral-200 bg-light-white p-4 text-sm leading-7 text-neutral-700 md:text-base">{{ $this->impression->comment ?? __('unavailable.com_notfound') }}</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-neutral-200 bg-white p-5 sm:p-6 lg:p-8">
        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,2fr)] lg:gap-10">
            <div class="flex flex-col gap-4">
                <div>
                    <h2 class="text-xl font-semibold sm:text-2xl">{{ __('title.impression_title') }}</h2>
                    <p class="mt-2 text-sm leading-6 text-text-light">{{ __('text.impression_desc') }}</p>
                </div>
                <div>
                    <label for="impression-score" class="mb-2 block text-sm font-medium text-text-light">{{ __('title.general_note') }}</label>
                    <div class="flex items-center gap-2">
                        <input type="number" wire:model="impressionScore" id="impression-score" name="impression_score" min="0" max="20" step="0.01" placeholder="0" class="h-12 w-28 rounded-xl border border-neutral-200 px-4 text-2xl font-semibold outline-none transition focus:border-main-red focus:ring-2 focus:ring-main-red/10">
                        <span class="text-xl font-medium text-text-light">/20</span>
                    </div>
                </div>
            </div>
            <div class="flex flex-col gap-3 pt-5 lg:pl-10 lg:pt-0">
                <label for="global-comment" class="text-base font-semibold">{{ __('text.general_com') }}<span class="text-sm font-normal text-text-light">{{ __('text.optional') }}</span></label>
                <textarea wire:model="globalComment" name="global_comment" id="global-comment" rows="6" class="w-full flex-1 resize-y rounded-xl border border-neutral-200 bg-light-white px-4 py-3 text-sm outline-none transition placeholder:text-neutral-400 focus:border-main-red focus:ring-2 focus:ring-main-red/10" placeholder="Votre appréciation générale de l'étudiant..."></textarea>
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-neutral-200 bg-white p-5 sm:p-6">
        <h2 class="text-xl font-semibold">{{ __('title.save_jiri') }}</h2>
        <div class="mt-5 grid gap-3 md:grid-cols-2">
            <label for="private-save" class="flex cursor-pointer items-start gap-3 rounded-xl border border-neutral-200 p-4 transition hover:bg-light-white has-[:checked]:border-main-red has-[:checked]:bg-red-50">
                <input type="radio" name="save" id="private-save" value="draft" class="mt-1 accent-main-red">
                <div>
                    <span class="block font-medium">{{ __('title.draft_jiri') }}</span>
                    <p class="mt-1 text-sm leading-6 text-text-light">{{ __('text.jiri_draft_desc') }}</p>
                </div>
            </label>

            <label for="public-save" class="flex cursor-pointer items-start gap-3 rounded-xl border border-neutral-200 p-4 transition hover:bg-light-white has-[:checked]:border-main-red has-[:checked]:bg-red-50">
                <input type="radio" name="save" id="public-save" value="submitted" checked class="mt-1 accent-main-red">
                <div>
                    <span class="block font-medium">{{ __('title.send_jiri') }}</span>
                    <p class="mt-1 text-sm leading-6 text-text-light">{{ __('text.jiri_send_desc') }}</p>
                </div>
            </label>
        </div>
        <div class="mt-5 flex justify-end gap-3">
            <a href="{{ route('students.show', ['jiri' => $jiri,'student' => $student,'evaluator' => $evaluator,]) }}" class="btn-sec">Annuler</a>
            <button type="button" wire:click="submit" class="btn-main">{{ __('actions.save') }}</button>
        </div>
    </section>
</div>
