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
    <div class="mb-8 flex items-center gap-3">
        <h1 class="text-3xl font-semibold md:text-4xl">Résultats de {{ $student->firstname }} {{ $student->lastname }}</h1>
        <button type="button" @click="$dispatch('open-drawer', {id: '{{ $jiri->id }}'})" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg transition hover:bg-neutral-100" title="Changer d'étudiant" aria-label="Changer d'étudiant">
            <x-svg.up-down-arrow />
        </button>
    </div>
    <section>
        <h2 class="sr-only">{{ __('title.students_projects') }}</h2>
        <div x-data="{ selectedTab: 'portfolio' }" class="w-full">
            <div class="overflow-x-auto">
                <x-generic.projects.projects-tab :show-impressions="true"/>
            </div>
            <div class="rounded-b-2xl border border-t-0 border-neutral-200 bg-white p-4 sm:p-6 lg:p-8">
                <div x-cloak x-show="selectedTab === 'portfolio'" role="tabpanel">
                    <x-admin.students.tabpannel
                        title="Portfolio"
                        :jiri="$jiri"
                        :student="$student"
                        :evaluators="$this->evaluators"
                        :score="14"
                    />
                </div>

                <div x-cloak x-show="selectedTab === 'reproduction'" role="tabpanel">
                    <x-admin.students.tabpannel
                        title="Site reproduction"
                        :jiri="$jiri"
                        :student="$student"
                        :evaluators="$this->evaluators"
                        :score="16"
                    />
                </div>

                <div x-cloak x-show="selectedTab === 'vm'" role="tabpanel">
                    <x-admin.students.tabpannel
                        title="Le Vieux Moulin"
                        :jiri="$jiri"
                        :student="$student"
                        :evaluators="$this->evaluators"
                        :score="15"
                    />
                </div>
                <div x-cloak x-show="selectedTab === 'impressions'" role="tabpanel">
                    <x-admin.students.tabpannel
                        title="Impressions générales"
                        :jiri="$jiri"
                        :student="$student"
                        :evaluators="$this->evaluators"
                        :score="18"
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
                        <h2 class="text-sm font-medium text-text-light">Cote finale calculée</h2>
                        <span class="mt-2 block text-4xl font-semibold text-main-red">15,55/20</span>
                    </div>

                    <div class="w-full sm:w-56">
                        <label for="weighting" class="mb-2 block text-sm font-medium text-text-light">Scénario de pondération</label>

                        <select id="weighting" class="w-full rounded-lg border border-neutral-200 bg-white px-4 py-2.5 text-sm font-medium outline-none focus:border-main-red">
                            <option value="1">Pondération initiale</option>
                            <option value="2">Pondération 2</option>
                            <option value="3">Pondération 3</option>
                        </select>
                    </div>

                </div>

                <div class="mt-6 border-t border-neutral-200 pt-5">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <h3 class="font-semibold">Répartition des pondérations</h3>

                        <button type="button" class="text-sm font-medium text-main-red transition hover:underline" title="Créer un nouveau scénario de pondération">+ Nouveau scénario</button>
                    </div>

                    <ul class="space-y-3">

                        <li class="flex items-center justify-between gap-4">
                            <span class="flex items-center gap-3 text-sm text-text-light">Portfolio</span>
                            <span class="text-sm font-semibold">30 %</span>
                        </li>

                        <li class="flex items-center justify-between gap-4">
                            <span class="flex items-center gap-3 text-sm text-text-light">Site reproduction</span>
                            <span class="text-sm font-semibold">25 %</span>
                        </li>
                        <li class="flex items-center justify-between gap-4">
                            <span class="flex items-center gap-3 text-sm text-text-light">Le Vieux Moulin</span>
                            <span class="text-sm font-semibold">25 %</span>
                        </li>
                    </ul>

                    <div class="mt-4 flex items-center justify-between pt-4">
                        <span class="text-sm font-medium text-text-light">Pondération totale</span>
                        <span class="font-semibold">100 %</span>
                    </div>

                </div>
            </div>
            <div class="flex flex-col rounded-2xl border border-neutral-200 bg-white p-5 sm:p-6">
                <h2 class="text-lg font-semibold">Cote après délibération</h2>
                <p class="mt-2 text-sm leading-6 text-text-light">Cote définitive attribuée à l'étudiant à la suite de la délibération.</p>

                <div class="mt-6">
                    <label for="adjusted-score" class="mb-2 block text-sm font-medium">Cote définitive</label>

                    <div class="flex items-center gap-3">
                        <input type="number" id="adjusted-score" name="adjusted_score" min="0" max="20" step="0.01" placeholder="0" class="h-14 min-w-0 flex-1 rounded-xl border border-neutral-200 px-4 text-3xl font-semibold outline-none transition focus:border-main-red focus:ring-2 focus:ring-main-red/10">

                        <span class="text-xl font-medium text-text-light">/20</span>
                    </div>
                </div>

                <div class="mt-auto pt-6">
                    <button type="button" class="btn-main w-full" title="Enregistrer la cote après délibération">Enregistrer</button>
                </div>

            </div>

        </div>
    </section>
</div>
