<?php

use App\Models\Assignment;
use App\Models\Contact;
use App\Models\Jiri;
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
                <x-generic.projects.projects-tab :tabs="$this->assignments->pluck('project.name', 'id')" :show-impressions="true" />
            </div>
            <div class="rounded-b-2xl border border-t-0 border-neutral-200 bg-white p-4 sm:p-6 lg:p-8">
                @foreach ($this->assignments as $assignment)
                    <div x-cloak x-show="selectedTab === '{{ $assignment->id }}'" role="tabpanel">
                        <x-admin.evaluators.tabpannel :title="$assignment->project->name" :jiri="$jiri" :evaluator="$evaluator" :students="$this->students" />
                    </div>
                @endforeach
                <div x-cloak x-show="selectedTab === 'impressions'" role="tabpanel">
                    <x-admin.evaluators.tabpannel title="Impressions générales" :jiri="$jiri" :evaluator="$evaluator" :students="$this->students" />
                </div>
            </div>
        </div>
    </section>
</div>
