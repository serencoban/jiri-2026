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

new #[Layout('layouts::admin', ['title' => 'Évaluations'])] class extends Component {

    public Jiri $jiri;
    public Contact $evaluator;

    public function mount(Jiri $jiri, Contact $evaluator): void
    {
        $this->jiri = auth()->user()->jiris()->findOrFail($jiri->id);
        $this->evaluator = $this->jiri->evaluators()->findOrFail($evaluator->id);
    }

    #[Computed]
    public function students()
    {
        return $this->jiri->evaluated()->get();
    }

    #[Computed]
    public function assignments()
    {
        return Assignment::query()
            ->where('jiri_id', $this->jiri->id)
            ->with('project')
            ->get()
            ->sortBy('project.name');
    }

    #[Computed]
    public function scoresByAssignment()
    {
        return Score::query()
            ->where('evaluator_id', $this->evaluator->id)
            ->whereHas('implementation', function ($query) {
                $query->whereIn('assignment_id', $this->assignments->pluck('id'))
                    ->whereIn('contact_id', $this->submittedStudentIds)
                    ->where('is_excluded', false);
            })
            ->with('implementation')
            ->get()
            ->groupBy('implementation.assignment_id')
            ->map(function ($scores) {
                return $scores->pluck('score', 'implementation.contact_id');
            });
    }

    #[Computed]
    public function impressionScores()
    {
        return Impression::query()
            ->where('jiri_id', $this->jiri->id)
            ->where('evaluator_id', $this->evaluator->id)
            ->whereIn('student_id', $this->submittedStudentIds)
            ->pluck('impression_score', 'student_id');
    }

    public function studentsForAssignment($assignmentId)
    {
        return $this->jiri->evaluated()
            ->whereDoesntHave('implementations', function ($query) use ($assignmentId) {
                $query->where('assignment_id', $assignmentId)
                    ->where('is_excluded', true);
            })
            ->get();
    }

    #[Computed]
    public function submittedStudentIds()
    {
        return Evaluation::query()
            ->where('jiri_id', $this->jiri->id)
            ->where('evaluator_id', $this->evaluator->id)
            ->whereNotNull('submitted_at')
            ->whereIn('student_id', $this->students->pluck('id'))
            ->pluck('student_id');
    }
};

?>

<div>

    <div class="pb-8">
        <div class="flex items-center gap-3">
            <h1 class="text-3xl font-semibold md:text-4xl">Évaluations de {{ $evaluator->firstname }} {{ $evaluator->lastname }}</h1>
            <button type="button" @click="$dispatch('open-drawer', { form: 'evaluation.evaluators.list', id: '{{ $jiri->id }}' })" title="Changer d'évaluateur" aria-label="Changer d'évaluateur">
                <x-svg.up-down-arrow />
            </button>
        </div>
    </div>

    <section>
        <h2 class="sr-only">{{ __('title.students_projects') }}</h2>
        <div x-data="{ selectedTab: '{{ $this->assignments->pluck('id')->first() ?: 'impressions' }}' }" class="w-full">
            <div class="overflow-x-auto">
                <x-generic.projects.projects-tab :tabs="$this->assignments->pluck('project.name', 'id')" :show-impressions="true"/>
            </div>
            <div class="rounded-b-2xl border border-t-0 border-neutral-200 bg-white p-4 sm:p-6 lg:p-8">
                @foreach ($this->assignments as $assignment)
                    <div x-cloak x-show="selectedTab === '{{ $assignment->id }}'" role="tabpanel">
                        <x-admin.evaluators.tabpannel
                            :title="$assignment->project->name"
                            :jiri="$jiri"
                            :evaluator="$evaluator"
                            :students="$this->studentsForAssignment($assignment->id)"
                            :scores="$this->scoresByAssignment->get($assignment->id, collect())"
                        />
                    </div>
                @endforeach

                <div x-cloak x-show="selectedTab === 'impressions'" role="tabpanel">
                    <x-admin.evaluators.tabpannel
                        title="Impressions générales"
                        :jiri="$jiri"
                        :evaluator="$evaluator"
                        :students="$this->students"
                        :scores="$this->impressionScores"
                    />
                </div>
            </div>
        </div>
    </section>
</div>
