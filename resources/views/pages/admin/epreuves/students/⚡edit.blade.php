<?php

use App\Models\Assignment;
use App\Models\Contact;
use App\Models\Jiri;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::admin', ['title' => 'Modifier une évaluation'])]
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
    public function assignments()
    {
        return Assignment::query()
            ->where('jiri_id', $this->jiri->id)
            ->with('project')
            ->get()
            ->sortBy('project.name');
    }

    #[Computed]
    public function implementations()
    {
        return $this->student
            ->implementations()
            ->whereHas('assignment', function ($query) {
                $query->where('jiri_id', $this->jiri->id);
            })
            ->get();
    }

    #[Computed]
    public function linksByAssignment()
    {
        return $this->implementations->pluck('links', 'assignment_id');
    }
};

?>
<div>
    <div class="flex flex-col gap-4 pb-8 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-3xl font-semibold md:text-4xl">Modifier l'évaluation de {{ $student->firstname }} {{ $student->lastname }}</h1>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('students.show', ['jiri' => $jiri, 'student' => $student, 'evaluator' => $evaluator]) }}" class="btn-sec">Annuler</a>
            <button type="button" class="btn-main">{{ __('actions.save') }}</button>
        </div>
    </div>

<section>
    <h2 class="sr-only">{{ __('title.students_projects') }}</h2>

    <div x-data="{ selectedTab: '{{ $this->assignments->pluck('id')->first() }}' }" class="w-full">
        <div class="overflow-x-auto">
            <x-generic.projects.projects-tab :tabs="$this->assignments->pluck('project.name', 'id')" />
        </div>

        <div class="rounded-b-2xl border border-t-0 border-neutral-200 bg-white p-4 sm:p-6 lg:p-8">
            @forelse ($this->assignments as $assignment)
                <div x-cloak x-show="selectedTab === '{{ $assignment->id }}'" role="tabpanel">
                    <x-evaluation.students.tabpannel :assignment="$assignment" :links="$this->linksByAssignment->get($assignment->id, [])" />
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
                    <h2 class="text-xl font-semibold text-neutral-900 sm:text-2xl">{{ __('title.impression_title') }}</h2>
                    <p class="mt-2 text-sm leading-6 text-text-light">{{ __('text.impression_desc') }}</p>
                </div>

                <div>
                    <label for="impression-score" class="mb-2 block text-sm font-medium text-text-light">{{ __('title.general_note') }}</label>
                    <div class="flex items-center gap-2">
                        <input type="number" id="impression-score" name="impression_score" min="0" max="20" step="0.01" placeholder="0" class="h-12 w-28 rounded-xl border border-neutral-200 px-4 text-2xl font-semibold outline-none focus:border-main-red">
                        <span class="text-xl font-medium text-text-light">/20</span>
                    </div>
                </div>
            </div>

            <div class="flex min-w-0 flex-col gap-3 lg:pl-10">
                <label for="global-comment" class="text-base font-semibold">{{ __('text.general_com') }}</label>
                <textarea name="global_comment" id="global-comment" rows="6" class="w-full flex-1 resize-y rounded-xl border border-neutral-200 bg-light-white p-4 text-sm outline-none focus:border-main-red" placeholder="Votre appréciation générale de l'étudiant..."></textarea>
            </div>
        </div>
    </section>
</div>

