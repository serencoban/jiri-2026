<?php

use App\Models\Contact;
use App\Models\Jiri;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::admin', ['title' => 'Evaluations de Seren'])] class extends Component {
    public Jiri $jiri;
    public Contact $student;

    public function mount(Jiri $jiri, Contact $student): void
    {
        $this->jiri = $jiri;
        $this->student = $student;
    }
};
?>

<div>
    <div class="pb-8">
        <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-3xl font-semibold md:text-4xl">{{ __('title.student_evaluation') }} {{ $student->firstname }} {{ $student->lastname }}</h1>
                    <div x-data>
                        <button type="button" @click="$dispatch('open-drawer', { form: 'evaluation.students.list' })" class="flex h-9 w-9 items-center justify-center rounded-lg transition hover:bg-neutral-100" aria-label="Changer d'élève">
                            <x-svg.up-down-arrow />
                        </button>
                    </div>
                </div>
            </div>
            <a href="#" class="btn-main shrink-0">{{ __('actions.add_project') }}</a>
        </div>
    </div>

    <section>
        <h2 class="sr-only">{{ __('title.students_projects') }}</h2>
        <div x-data="{ selectedTab: 'portfolio' }" class="w-full">
            <x-generic.projects.projects-tab />
            <div class="rounded-b-2xl border border-t-0 border-neutral-200 bg-white p-4 sm:p-6 lg:p-8">
                <div x-cloak x-show="selectedTab === 'portfolio'" role="tabpanel">
                    <x-admin.projects.tabpannel title="Portfolio" />
                </div>

                <div x-cloak x-show="selectedTab === 'reproduction'" role="tabpanel">
                    <x-admin.projects.tabpannel title="Site reproduction" />
                </div>

                <div x-cloak x-show="selectedTab === 'vm'" role="tabpanel">
                    <x-admin.projects.tabpannel title="Le Vieux Moulin" />
                </div>
            </div>
        </div>
    </section>
    <section class=" mt-8  rounded-2xl border border-neutral-200 bg-white p-5 sm:p-6 lg:p-8">
        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,2fr)] lg:gap-10">
            <div class="flex min-w-0 flex-col gap-4">
                <div>
                    <h2 class="text-xl font-semibold text-neutral-900 sm:text-2xl">Impression générale</h2>
                    <p class="mt-2 text-sm leading-6 text-text-light">Appréciation générale des compétences de l'étudiant, attribuée indépendamment des notes de ses projets.</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-3xl font-semibold text-main-red">12/20</span>
                </div>
            </div>

            <div class="flex min-w-0 flex-col gap-3 pt-5 lg:pl-10 lg:pt-0">
                <h3 class="text-base font-semibold">Commentaire général</h3>

                <p class="flex-1 rounded-xl border border-neutral-200 bg-light-white p-4 text-sm leading-7 text-neutral-700 md:text-base">
                    Un gentil commentaire...
                </p>
            </div>

        </div>
    </section>
</div>
