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

<div class="space-y-6">
    <div class="pb-2">
        <h1 class="text-2xl font-semibold sm:text-3xl lg:text-4xl">{{ __('title.student_evaluation') }} {{ $student->firstname }} {{ $student->lastname }}</h1>

    </div>

    <section>
        <h2 class="sr-only">{{ __('title.students_projects') }}</h2>
        <div x-data="{ selectedTab: 'portfolio' }" class="w-full min-w-0">
            <div class="overflow-x-auto">
                <x-generic.projects.projects-tab />
            </div>
            <div class="rounded-b-2xl border border-t-0 border-neutral-200 bg-white p-4 sm:p-6 lg:p-8">
                <div x-cloak x-show="selectedTab === 'portfolio'" role="tabpanel">
                    <x-evaluation.students.tabpannel title="Portfolio" identifier="portfolio" :weight="30" />
                </div>
                <div x-cloak x-show="selectedTab === 'reproduction'" role="tabpanel">
                    <x-evaluation.students.tabpannel title="Site reproduction" identifier="reproduction" :weight="20" />
                </div>
                <div x-cloak x-show="selectedTab === 'vm'" role="tabpanel">
                    <x-evaluation.students.tabpannel title="Le Vieux Moulin" identifier="vm" :weight="30" />
                </div>
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-neutral-200 bg-white p-5 sm:p-6 lg:p-8">
        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,2fr)] lg:gap-10">
            <div class="flex flex-col gap-4">
                <div>
                    <h2 class="text-xl font-semibold sm:text-2xl">Impression générale</h2>
                    <p class="mt-2 text-sm leading-6 text-text-light">Attribuez une note reflétant votre appréciation générale des compétences de l'étudiant, indépendamment des notes de ses projets.</p>
                </div>
                <div>
                    <label for="impression-score" class="mb-2 block text-sm font-medium text-text-light">Note générale</label>
                    <div class="flex items-center gap-2">
                        <input type="number" id="impression-score" name="impression_score" min="0" max="20" step="0.01" placeholder="0" class="h-12 w-28 rounded-xl border border-neutral-200 px-4 text-2xl font-semibold outline-none transition focus:border-main-red focus:ring-2 focus:ring-main-red/10">
                        <span class="text-xl font-medium text-text-light">/20</span>
                    </div>
                </div>
            </div>
            <div class="flex flex-col gap-3 pt-5 lg:pl-10 lg:pt-0">
                <label for="global-comment" class="text-base font-semibold">Commentaire général <span class="text-sm font-normal text-text-light">(facultatif)</span></label>
                <textarea name="global_comment" id="global-comment" rows="6" class="w-full flex-1 resize-y rounded-xl border border-neutral-200 bg-light-white px-4 py-3 text-sm outline-none transition placeholder:text-neutral-400 focus:border-main-red focus:ring-2 focus:ring-main-red/10" placeholder="Votre appréciation générale de l'étudiant..."></textarea>
            </div>
        </div>
    </section>
    <section class="rounded-2xl border border-neutral-200 bg-white p-5 sm:p-6">
        <h2 class="text-xl font-semibold">Enregistrement de l'évaluation</h2>
        <div class="mt-5 grid gap-3 md:grid-cols-2">
            <label for="private-save" class="flex cursor-pointer items-start gap-3 rounded-xl border border-neutral-200 p-4 transition hover:bg-light-white has-[:checked]:border-main-red has-[:checked]:bg-red-50">
                <input type="radio" name="save" id="private-save" value="draft" checked class="mt-1 accent-main-red">
                <div>
                    <span class="block font-medium">Sauvegarder en privé</span>
                    <p class="mt-1 text-sm leading-6 text-text-light">Conserver vos notes et commentaires en brouillon sans les transmettre au professeur.</p>
                </div>
            </label>
            <label for="public-save" class="flex cursor-pointer items-start gap-3 rounded-xl border border-neutral-200 p-4 transition hover:bg-light-white has-[:checked]:border-main-red has-[:checked]:bg-red-50">
                <input type="radio" name="save" id="public-save" value="submitted" class="mt-1 accent-main-red">
                <div>
                    <span class="block font-medium">Sauvegarder et transmettre</span>
                    <p class="mt-1 text-sm leading-6 text-text-light">Transmettre vos notes et votre impression générale au professeur.</p>
                </div>
            </label>
        </div>

        <div class="mt-5 flex justify-end">
            <button type="button" class="btn-main w-full sm:w-auto" title="Sauvegarder l'évaluation de l'étudiant">Sauvegarder</button>
        </div>
    </section>

</div>
