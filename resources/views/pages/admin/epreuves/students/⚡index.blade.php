<?php

use App\Models\Contact;
use App\Models\Jiri;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::admin', ['title' => 'Titre $dynamique '])] class extends Component
{
    public Jiri $jiri;
    public Contact $student;

    public function mount(Jiri $jiri, Contact $student): void
    {
        $this->jiri = $jiri;
        $this->student = $student;
    }

    #[Computed]
    public function implementations()
    {
        return $this->student
            ->implementations()
            ->whereHas('assignment', function ($query) {
                $query->where('jiri_id', $this->jiri->id);
            })
            ->with('assignment.project')
            ->get();
    }

    #[Computed]
    public function evaluators()
    {
        return $this->jiri
            ->evaluators()
            ->get();
    }
};
?>

<div>
    <div class="pb-8">
        <div class="flex items-center gap-3">
            <h1 class="text-3xl font-semibold md:text-4xl">
                Les évaluateurs qui ont évalué {{ $student->firstname }} {{ $student->lastname }}
            </h1>
            <button type="button" @click="$dispatch('open-drawer')" class="flex h-9 w-9 items-center justify-center rounded-lg transition hover:bg-neutral-100" aria-label="Changer d'étudiant">
                <x-svg.up-down-arrow />
            </button>
        </div>
        <div class="mt-4 flex items-center gap-2">
            <span class="text-base text-text-light">Côte globale de l’élève :</span>
            <span class="text-xl font-semibold text-main-red">16/20</span>
        </div>
    </div>

    <section>
        <h2 class="sr-only">{{ __('title.students_projects') }}</h2>
        <div x-data="{ selectedTab: 'portfolio' }" class="w-full">
            <div class="overflow-x-auto">
                <x-generic.projects.projects-tab />
            </div>
            <div class="rounded-b-2xl border border-t-0 border-neutral-200 bg-white p-4 sm:p-6 lg:p-8">
                <div x-cloak x-show="selectedTab === 'portfolio'" role="tabpanel">
                    <x-admin.students.tabpannel
                        title="Portfolio"
                        :jiri="$jiri"
                        :student="$student"
                        :evaluators="$this->evaluators"
                    />
                </div>
                <div x-cloak x-show="selectedTab === 'reproduction'" role="tabpanel">
                    <x-admin.students.tabpannel
                        title="Le Site de reproduction"
                        :jiri="$jiri"
                        :student="$student"
                        :evaluators="$this->evaluators"
                    />
                </div>
                <div x-cloak x-show="selectedTab === 'vm'" role="tabpanel">
                    <x-admin.students.tabpannel
                        title="Le Vieux Moulin"
                        :jiri="$jiri"
                        :student="$student"
                        :evaluators="$this->evaluators"
                    />
                </div>
            </div>
        </div>
    </section>
</div>
