<?php

use App\Models\Assignment;
use App\Models\Contact;
use App\Models\Jiri;
use App\Models\Evaluation;
use App\Models\Score;
use App\Models\Impression;
use App\Models\Deliberation;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;


new #[Layout('layouts::admin', ['title' => 'Titre $dynamique '])]
class extends Component {
    public Jiri $jiri;
    public Contact $student;
    public $delibScore = '';

    public function mount(Jiri $jiri, Contact $student): void
    {
        $this->jiri = auth()->user()->jiris()->findOrFail($jiri->id);
        $this->student = $this->jiri->evaluated()->findOrFail($student->id);

        $deliberation = Deliberation::query()
            ->where('jiri_id', $this->jiri->id)
            ->where('student_id', $this->student->id)
            ->first();

        if ($deliberation) {
            $this->delibScore = $deliberation->delib_score;
        }
    }

    #[Computed]
    public function scoresByAssignment()
    {
        return Score::query()
            ->whereIn('implementation_id', $this->implementations->pluck('id'))
            ->whereIn('evaluator_id', $this->submittedEvaluatorIds)
            ->with('implementation')
            ->get()
            ->groupBy('implementation.assignment_id')
            ->map(function ($scores) {
                return $scores->pluck('score', 'evaluator_id');
            });
    }

    #[Computed]
    public function impressionScores()
    {
        return Impression::query()
            ->where('jiri_id', $this->jiri->id)
            ->where('student_id', $this->student->id)
            ->whereIn('evaluator_id', $this->submittedEvaluatorIds)
            ->pluck('impression_score', 'evaluator_id');
    }

    #[Computed]
    public function evaluators()
    {
        return $this->jiri->evaluators()->get();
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
    public function impressionWeight()
    {
        return 100 - $this->assignments->sum('weight');
    }

    #[Computed]
    public function finalScore(): ?float
    {
        $finalScore = 0;

        foreach ($this->assignments as $assignment) {
            $scores = $this->scoresByAssignment->get($assignment->id, collect());
            $average = $scores->avg();
            if ($average === null) {
                return null;
            }
            $finalScore += $average * ($assignment->weight / 100);
        }

        if ($this->impressionWeight > 0) {
            $averageImpression = $this->impressionScores->avg();
            if ($averageImpression === null) {
                return null;
            }
            $finalScore += $averageImpression * ($this->impressionWeight / 100);
        }
        return round($finalScore, 2);
    }

    public function saveDeliberation(): void
    {
        $this->validate([
            'delibScore' => ['required', 'numeric', 'min:0', 'max:20', 'decimal:0,2',],
        ]);

        $jiri = auth()->user()->jiris()->findOrFail($this->jiri->id);
        $student = $jiri->evaluated()->findOrFail($this->student->id);

        Deliberation::updateOrCreate(
            ['jiri_id' => $jiri->id, 'student_id' => $student->id,],
            ['delib_score' => $this->delibScore]
        );

        $this->dispatch('toast', message: __('text.deliberation_saved'), type: 'success');
    }

    #[Computed]
    public function submittedEvaluatorIds()
    {
        return Evaluation::query()
            ->where('jiri_id', $this->jiri->id)
            ->where('student_id', $this->student->id)
            ->whereNotNull('submitted_at')
            ->whereIn('evaluator_id', $this->evaluators->pluck('id'))
            ->pluck('evaluator_id');
    }
};
?>
<div>
    <div class="mb-8 flex items-center gap-3">
        <h1 class="text-3xl font-semibold md:text-4xl">{{ __('title.student_results', ['name' => $student->firstname . ' ' . $student->lastname]) }}</h1>
        <button type="button"
                @click="$dispatch('open-drawer', { form: 'evaluation.students.list', id: '{{ $jiri->id }}' })"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg transition hover:bg-neutral-100"
                title="{{ __('actions.change_student') }}" aria-label="{{ __('actions.change_student') }}">
            <x-svg.up-down-arrow/>
        </button>
    </div>
    <section>
        <h2 class="sr-only">{{ __('title.students_projects') }}</h2>
        <div x-data="{ selectedTab: '{{ $this->assignments->pluck('id')->first() ?: 'impressions' }}' }" class="w-full">
            <div class="overflow-x-auto">
                <x-generic.projects.projects-tab :tabs="$this->assignments->pluck('project.name', 'id')" :show-impressions="true" />
            </div>
            <div class="rounded-b-2xl border border-t-0 border-neutral-200 bg-white p-4 sm:p-6 lg:p-8">

                @foreach ($this->assignments as $assignment)
                    <div x-cloak x-show="selectedTab === '{{ $assignment->id }}'" role="tabpanel">
                        <x-admin.students.tabpannel
                            :title="$assignment->project->name"
                            :jiri="$jiri"
                            :student="$student"
                            :evaluators="$this->evaluators"
                            :scores="$this->scoresByAssignment->get($assignment->id, collect())"
                        />
                    </div>
                @endforeach

                <div x-cloak x-show="selectedTab === 'impressions'" role="tabpanel">
                    <x-admin.students.tabpannel
                        :title="__('title.general_impressions')"
                        :jiri="$jiri"
                        :student="$student"
                        :evaluators="$this->evaluators"
                        :scores="$this->impressionScores"
                    />
                </div>

            </div>
        </div>
    </section>

    <section class="pb-8">
        <div class="mt-6 grid grid-cols-1 items-stretch gap-4 lg:grid-cols-3 lg:gap-6">
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 sm:p-6 lg:col-span-2">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h2 class="text-sm font-medium text-text-light">{{ __('title.calculated_final_score') }}</h2>
                        <span class="mt-2 block text-4xl font-semibold text-main-red">{{ $this->finalScore ?? '-' }}/20</span>
                    </div>
                    <div class="w-full sm:w-56">
                        <label for="weighting" class="mb-2 block text-sm font-medium text-text-light">{{ __('title.weighting_scenario') }}</label>
                        <select id="weighting" class="w-full rounded-lg border border-neutral-200 bg-white px-4 py-2.5 text-sm font-medium outline-none focus:border-main-red">
                            <option value="1">{{ __('title.initial_weighting') }}</option>
                            <option value="2">{{ __('title.numbered_weighting', ['number' => 2]) }}</option>
                            <option value="3">{{ __('title.numbered_weighting', ['number' => 3]) }}</option>
                        </select>
                    </div>
                </div>
                <div class="mt-6 border-t border-neutral-200 pt-5">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <h3 class="font-semibold">{{ __('title.weighting_distribution') }}</h3>
                        <button type="button" class="text-sm font-medium text-main-red transition hover:underline" title="{{ __('actions.create_weighting_scenario') }}">+ {{ __('actions.new_scenario') }}</button>
                    </div>

                    <ul class="space-y-3">
                        @forelse ($this->assignments as $assignment)
                            <li class="flex items-center justify-between gap-4">
                                <span class="text-sm text-text-light">{{ $assignment->project->name }}</span>
                                <span class="text-sm font-semibold">{{ $assignment->weight }} %</span>
                            </li>
                        @empty
                            <li class="text-sm text-text-light">{{ __('unavailable.assignment_notfound') }}</li>
                        @endforelse

                        <li class="flex items-center justify-between gap-4">
                            <span class="text-sm text-text-light">{{ __('title.general_impression') }}</span>
                            <span class="text-sm font-semibold">{{ $this->impressionWeight }} %</span>
                        </li>
                    </ul>

                    <div class="mt-4 flex items-center justify-between border-t border-neutral-200 pt-4">
                        <span class="text-sm font-medium text-text-light">{{ __('title.total_weighting') }}</span>
                        <span class="font-semibold">{{ $this->assignments->sum('weight') + $this->impressionWeight }} %</span>
                    </div>
                </div>
            </div>
            <div class="flex flex-col rounded-2xl border border-neutral-200 bg-white p-5 sm:p-6">
                <h2 class="text-lg font-semibold">{{ __('title.deliberation_score') }}</h2>
                <p class="mt-2 text-sm leading-6 text-text-light">{{ __('text.deliberation_desc') }}</p>

                <div class="mt-6">
                    <label for="delib-score" class="mb-2 block text-sm font-medium">{{ __('title.final_score') }}</label>
                    <div class="flex items-center gap-3">
                        <input type="number" wire:model="delibScore" id="delib-score" name="delib_score" min="0" max="20" step="0.01" placeholder="0" class="h-14 min-w-0 flex-1 rounded-xl border border-neutral-200 px-4 text-3xl font-semibold outline-none transition focus:border-main-red focus:ring-2 focus:ring-main-red/10">
                        <span class="text-xl font-medium text-text-light">/20</span>
                    </div>
                    @error('delibScore')
                    <p class="mt-2 text-sm text-main-red">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mt-auto pt-6">
                    <button type="button" wire:click="saveDeliberation" class="btn-main w-full" title="{{ __('actions.save_deliberation') }}">{{ __('actions.save') }}</button>
                </div>
            </div>
        </div>
    </section>
</div>
