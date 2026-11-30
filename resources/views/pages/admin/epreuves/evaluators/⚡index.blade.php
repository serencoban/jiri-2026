<?php

use App\Models\Contact;
use App\Models\Jiri;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::admin', ['title' => 'Evaluations de Seren'])]
class extends Component {
    public Jiri $jiri;
    public Contact $evaluator;

    public function mount(Jiri $jiri, Contact $evaluator): void
    {
        $this->jiri = $jiri;
        $this->evaluator = $evaluator;
    }

    #[\Livewire\Attributes\Computed]
    public function students()
    {
        return $this->jiri
            ->evaluated()
            ->get();
    }
};
?>

<div>
    <div class="pb-8">
        <div class="flex items-center gap-3">
            <h1 class="text-3xl font-semibold md:text-4xl">
                Les élèves évalué par {{ $evaluator->firstname }} {{ $evaluator->lastname }}
            </h1>
            <button type="button" @click="$dispatch('open-drawer')"
                    class="flex h-9 w-9 items-center justify-center rounded-lg transition hover:bg-neutral-100"
                    aria-label="Changer d'étudiant">
                <x-svg.up-down-arrow/>
            </button>
        </div>
    </div>

    <section>
        <h2 class="sr-only">{{ __('title.students_projects') }}</h2>
        <div x-data="{ selectedTab: 'portfolio' }" class="w-full">
            <div class="overflow-x-auto">
                <x-generic.projects.projects-tab/>
            </div>
            <div class="rounded-b-2xl border border-t-0 border-neutral-200 bg-white p-4 sm:p-6 lg:p-8">
                <div x-cloak x-show="selectedTab === 'portfolio'" role="tabpanel">
                    <x-admin.evaluators.tabpannel
                        title="Portfolio"
                        :jiri="$jiri"
                        :evaluator="$evaluator"
                        :students="$this->students"
                    />
                </div>
                <div x-cloak x-show="selectedTab === 'reproduction'" role="tabpanel">
                    <x-admin.evaluators.tabpannel
                        title="Portfolio"
                        :jiri="$jiri"
                        :evaluator="$evaluator"
                        :students="$this->students"
                    />
                </div>
                <div x-cloak x-show="selectedTab === 'vm'" role="tabpanel">
                    <x-admin.evaluators.tabpannel
                        title="Portfolio"
                        :jiri="$jiri"
                        :evaluator="$evaluator"
                        :students="$this->students"
                    />
                </div>
            </div>
        </div>
    </section>
</div>
