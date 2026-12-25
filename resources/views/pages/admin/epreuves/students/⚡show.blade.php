<?php

use App\Models\Assignment;
use App\Models\Contact;
use App\Models\Evaluation;
use App\Models\Jiri;
use App\Models\Score;
use App\Models\Impression;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::admin', ['title' => 'Évaluation'])]
class extends Component {

    public Jiri $jiri;
    public Contact $student;
    public Contact $evaluator;

    public function mount(Jiri $jiri, Contact $student, Contact $evaluator): void
    {
        $this->jiri = auth()->user()->jiris()->findOrFail($jiri->id);
        $this->student = $this->jiri->evaluated()->findOrFail($student->id);
        $this->evaluator = $this->jiri->evaluators()->findOrFail($evaluator->id);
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

    #[Computed]
    public function canEvaluate(): bool
    {
        return $this->jiri->status === 'ongoing'
            && $this->evaluator->user_id === auth()->id()
            && $this->evaluator->id === auth()->user()->contact_id;
    }

    #[Computed]
    public function scoresByAssignment()
    {
        if (!$this->isSubmitted) {
            return collect();
        }

        return Score::query()
            ->where('evaluator_id', $this->evaluator->id)
            ->whereIn('implementation_id', $this->implementations->pluck('id'))
            ->with('implementation')
            ->get()
            ->keyBy('implementation.assignment_id');
    }

    #[Computed]
    public function impression()
    {
        if (!$this->isSubmitted) {
            return null;
        }

        return Impression::query()
            ->where('jiri_id', $this->jiri->id)
            ->where('student_id', $this->student->id)
            ->where('evaluator_id', $this->evaluator->id)
            ->first();
    }

    #[Computed]
    public function isSubmitted(): bool
    {
        return Evaluation::query()
            ->where('jiri_id', $this->jiri->id)
            ->where('student_id', $this->student->id)
            ->where('evaluator_id', $this->evaluator->id)
            ->whereNotNull('submitted_at')
            ->exists();
    }
};

?>

<div>
    <div class="pb-8 flex justify-between">
        <div class="flex items-center gap-3">
            <h1 class="text-3xl font-semibold md:text-4xl">{{ __('title.student_evaluation') }} {{ $student->firstname }} {{ $student->lastname }}</h1>
            <button type="button"
                    @click="$dispatch('open-drawer', { form: 'evaluation.students.list', id: '{{ $jiri->id }}' })"
                    title="Changer d'étudiant" aria-label="Changer d'étudiant">
                <x-svg.up-down-arrow/>
            </button>
        </div>

        @if ($this->canEvaluate)
            <a href="{{ route('evaluations.edit', ['jiri' => $jiri, 'student' => $student, 'evaluator' => $evaluator]) }}"
               class="btn-main">{{__('actions.edit')}}</a>
        @endif
    </div>

    <section>
        <h2 class="sr-only">{{ __('title.students_projects') }}</h2>

        <div x-data="{ selectedTab: '{{ $this->assignments->pluck('id')->first() }}' }" class="w-full">
            <div class="overflow-x-auto">
                <x-generic.projects.projects-tab :tabs="$this->assignments->pluck('project.name', 'id')"/>
            </div>

            <div class="rounded-b-2xl border border-t-0 border-neutral-200 bg-white p-4 sm:p-6 lg:p-8">
                @forelse ($this->assignments as $assignment)
                    <div x-cloak x-show="selectedTab === '{{ $assignment->id }}'" role="tabpanel">
                        <x-admin.projects.tabpannel
                            :assignment="$assignment"
                            :links="$this->linksByAssignment->get($assignment->id, [])"
                            :evaluator="$evaluator"
                            :score="$this->scoresByAssignment->get($assignment->id)"
                        />
                    </div>
                @empty
                    <p class="text-sm text-text-light">{{ __('unavailable.assignment_notfound') }}</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="mt-8 rounded-2xl border border-neutral-200 bg-white p-5 sm:p-6 lg:p-8">
        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,2fr)] lg:gap-10">
            <div class="flex min-w-0 flex-col gap-4">
                <div>
                    <h2 class="text-xl font-semibold text-neutral-900 sm:text-2xl">{{__('title.impression_title')}}</h2>
                    <p class="mt-2 text-sm leading-6 text-text-light">{{__('text.impression_desc')}}</p>
                </div>
                <span class="text-3xl font-semibold text-main-red">{{ $this->impression->impression_score ?? '-' }}/20</span>
            </div>
            <div class="flex min-w-0 flex-col gap-3 lg:pl-10">
                <h3 class="text-base font-semibold">{{__('text.general_com')}}</h3>
                <p class="flex-1 rounded-xl border border-neutral-200 bg-light-white p-4 text-sm leading-7 text-neutral-700 md:text-base">{{ $this->impression->comment ?? __('unavailable.com_notfound') }}</p>
            </div>
        </div>
    </section>
</div>
