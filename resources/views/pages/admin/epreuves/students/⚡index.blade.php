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
            <h1 class="text-3xl font-semibold md:text-4xl">Résultats de {{ $student->firstname }} {{ $student->lastname }}</h1>
            <button type="button" @click="$dispatch('open-drawer')" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg transition hover:bg-neutral-100" title="Changer d'étudiant" aria-label="Changer d'étudiant">
                <x-svg.up-down-arrow />
            </button>
        </div>
        <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
            <div class="rounded-2xl border border-neutral-200 bg-white p-5">
                <h2 class="text-sm font-medium text-text-light">Cote finale calculée</h2>
                <span class="mt-2 block text-3xl font-semibold text-main-red">15,50/20</span>
            </div>
            <div class="flex flex-col gap-4 rounded-2xl border border-neutral-200 bg-white p-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <label for="adjusted-score" class="mb-2 block text-sm font-medium text-text-light">Cote après délibération</label>
                    <div class="flex items-center gap-2">
                        <input type="number" id="adjusted-score" name="adjusted_score" min="0" max="20" step="0.01" placeholder="0" class="h-12 w-28 rounded-xl border border-neutral-200 px-4 text-2xl font-semibold outline-none transition focus:border-main-red focus:ring-2 focus:ring-main-red/10">
                        <span class="text-xl font-medium text-text-light">/20</span>
                    </div>
                </div>
                <button type="button" class="btn-main h-12 w-full shrink-0 sm:w-auto" title="Enregistrer la cote après délibération">Enregistrer</button>
            </div>
        </div>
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
                        :is-impression="true"
                    />
                </div>
            </div>
        </div>
    </section>
</div>
