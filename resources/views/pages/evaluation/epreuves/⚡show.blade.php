<?php

use App\Models\Contact;
use App\Models\Jiri;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::evaluators', ['title' => 'Evaluations de Seren'])] class extends Component {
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
                </div>
            </div>
        </div>
    </div>

    <section>
        <h2 class="sr-only">{{ __('title.students_projects') }}</h2>
        <div x-data="{ selectedTab: 'portfolio' }" class="w-full">
            <x-generic.projects.projects-tab />
            <div class="rounded-b-2xl border border-t-0 border-neutral-200 bg-white p-4 sm:p-6 lg:p-8">
                <div x-cloak x-show="selectedTab === 'portfolio'" role="tabpanel">
                    <x-evaluation.students.tabpannel title="Portfolio" />
                </div>

                <div x-cloak x-show="selectedTab === 'reproduction'" role="tabpanel">
                    <x-evaluation.students.tabpannel title="Site reproduction" />
                </div>

                <div x-cloak x-show="selectedTab === 'vm'" role="tabpanel">
                    <x-evaluation.students.tabpannel title="Le Vieux Moulin" />
                </div>
            </div>
        </div>
    </section>
    <section class="mt-6 rounded-2xl border border-neutral-200 bg-white p-5 sm:p-6 lg:p-8">
        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,2fr)] lg:gap-10">
            <div class="flex flex-col justify-between">
                <div>

                    <h2 class="mt-1 text-xl font-semibold text-neutral-900 sm:text-2xl">
                        Côte globale
                    </h2>

                    <p class="mt-2 max-w-md text-sm leading-6 text-text-light">
                        Cette côte correspond à la moyenne des notes attribuées
                        aux différents projets de cet étudiant.
                    </p>
                </div>
                <span class="text-3xl font-semibold text-main-red">12/20</span>

            </div>

            <div>
                <label
                    for="global-comment"
                    class="mb-2 block text-sm font-semibold text-neutral-900"
                >
                    Commentaire global
                </label>

                <textarea
                    name="global_comment"
                    id="global-comment"
                    rows="6"
                    class="block w-full resize-y rounded-xl border border-neutral-200 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-neutral-400 focus:border-main-red focus:ring-2 focus:ring-main-red/10"
                    placeholder="Ajoutez un commentaire général sur le travail de l’étudiant..."
                ></textarea>
            </div>
        </div>
    </section>
</div>
