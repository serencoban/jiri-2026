<?php

use App\Enums\EnumsAttendanceRole;
use App\Models\Jiri;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Illuminate\Support\Facades\Gate;

new class extends Component {
    public bool $open = false;
    public int $step = 1;

    public string $name = '';
    public string $date = '';
    public string $beginsAt = '';
    public string $endsAt = '';

    public string $evaluatorSearch = '';
    public string $studentSearch = '';
    public string $projectSearch = '';

    public array $selectedEvaluators = [];
    public array $selectedStudents = [];
    public array $selectedProjects = [];
    public array $projectWeights = [];

    #[On('open-add-jiri')]
    public function open(): void
    {
        Gate::authorize('create', Jiri::class);
        $this->open = true;
    }

    public function close(): void
    {
        $this->open = false;
    }

    public function previousStep(): void
    {
        if ($this->step > 1) {
            $this->step--;
        }
    }

    public function nextStep(): void
    {
        if ($this->step === 1) {
            $this->validate($this->detailsRules());
        }

        if ($this->step < 4) {
            $this->step++;
        }
    }

    private function detailsRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date_format:Y-m-d'],
            'beginsAt' => ['required', 'date_format:H:i'],
            'endsAt' => ['required', 'date_format:H:i', 'after:beginsAt'],
        ];
    }

    private function contacts(string $search, array $excluded)
    {
        return auth()->user()->contacts()
            ->whereNull('archived_at')
            ->whereNotIn('id', $excluded)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query
                        ->where('firstname', 'like', '%' . $search . '%')
                        ->orWhere('lastname', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('firstname')->get();
    }

    #[Computed]
    public function evaluators()
    {
        return $this->contacts($this->evaluatorSearch, $this->selectedStudents);
    }

    #[Computed]
    public function students()
    {
        return $this->contacts($this->studentSearch, $this->selectedEvaluators);
    }

    #[Computed]
    public function projects()
    {
        return auth()->user()->projects()
            ->when($this->projectSearch, function ($query) {
                $query->where(function ($query) {
                    $query
                        ->where('name', 'like', '%' . $this->projectSearch . '%')
                        ->orWhere('description', 'like', '%' . $this->projectSearch . '%');
                });
            })
            ->orderBy('name')
            ->get();
    }

    public function submit(): void
    {
        Gate::authorize('create', Jiri::class);
        $this->validate($this->detailsRules());
        $this->validate([
            'selectedEvaluators' => ['array'],
            'selectedEvaluators.*' => ['uuid',
                Rule::exists('contacts', 'id')
                    ->where('user_id', auth()->id())
                    ->whereNull('archived_at'),
            ],
            'selectedStudents' => ['array'],
            'selectedStudents.*' => ['uuid',
                Rule::exists('contacts', 'id')
                    ->where('user_id', auth()->id())
                    ->whereNull('archived_at'),
            ],
            'selectedProjects' => ['array'],
            'selectedProjects.*' => ['uuid',
                Rule::exists('projects', 'id')
                    ->where('user_id', auth()->id()),
            ],
            'projectWeights' => ['array'],
        ]);

        $totalWeight = 0;
        $projects = [];
        foreach ($this->selectedProjects as $projectId) {
            $this->validate([
                'projectWeights.' . $projectId => [
                    'required',
                    'integer',
                    'min:1',
                    'max:100',
                ],
            ]);

            $totalWeight += $this->projectWeights[$projectId];
            $projects[$projectId] = ['weight' => $this->projectWeights[$projectId],];
        }

        if ($totalWeight > 100) {
            $this->addError('selectedProjects', __('validation.total_weight'));
            return;
        }

        DB::transaction(function () use ($projects) {
            $jiri = auth()->user()->jiris()->create([
                'name' => $this->name,
                'date' => $this->date,
                'begins_at' => $this->beginsAt,
                'ends_at' => $this->endsAt,
                'status' => 'upcoming',
            ]);

            $evaluators = [];
            foreach ($this->selectedEvaluators as $contactId) {
                $evaluators[$contactId] = [
                    'role' => EnumsAttendanceRole::Evaluator->value,
                ];
            }

            $students = [];
            foreach ($this->selectedStudents as $contactId) {
                $students[$contactId] = [
                    'role' => EnumsAttendanceRole::Evaluated->value,
                ];
            }

            $jiri->contacts()->attach($evaluators);
            $jiri->contacts()->attach($students);
            $jiri->projects()->attach($projects);
        });

        $this->reset();
        $this->resetValidation();
        $this->dispatch('jiri-created');
    }
};

?>

<x-modals.base open="$wire.open">
    <div class="flex items-start justify-between gap-4 mb-5">
        <div>
            <h2 class="mt-1 text-xl font-semibold sm:text-2xl">
                @if ($step === 1)
                    {{__('actions.add_jiri')}}
                @elseif ($step === 2)
                    {{__('actions.add_evaluators')}}
                @elseif ($step === 3)
                    {{__('actions.add_students')}}
                @else
                    {{__('actions.add_projects')}}
                @endif
            </h2>
        </div>
        <button type="button" wire:click="close"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-text-light transition hover:bg-neutral-100 hover:text-neutral-900"
                aria-label="Fermer">✕
        </button>
    </div>

    <div class="mb-6">
        <x-modals.steps :current-step="$step"/>
    </div>

    @if ($step === 1)
        <div class="space-y-5">
            <x-generic.form.input label="Nom de l'épreuve" name="name" id="jiri-name"
                                  placeholder="Design Web - Juin 2027" wire:model="name"/>
            <x-generic.form.input label="Date" name="date" id="jiri-date" type="date" wire:model="date"/>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <x-generic.form.input label="Heure de début" name="beginsAt" id="jiri-begins-at" type="time"
                                      wire:model="beginsAt"/>
                <x-generic.form.input label="Heure de fin" name="endsAt" id="jiri-ends-at" type="time"
                                      wire:model="endsAt"/>
            </div>
        </div>
    @endif

    @if ($step === 2)
        <x-modals.contacts.selection-list
            :contacts="$this->evaluators"
            search-model="evaluatorSearch"
            selection-model="selectedEvaluators"
            :selected-count="count($selectedEvaluators)"
        />
    @endif

    @if ($step === 3)
        <x-modals.contacts.selection-list
            :contacts="$this->students"
            search-model="studentSearch"
            selection-model="selectedStudents"
            :selected-count="count($selectedStudents)"
        />
    @endif

    @if ($step === 4)
        <div>
            <div class="mb-5">
                <x-generic.table.table-filter.search-input wire:model.live.debounce.300ms="projectSearch"/>
            </div>
            <div class="mb-4 flex items-center justify-between gap-4">
                <span class="text-sm text-text-light">{{ __('text.select_projects') }}</span>
                <span
                    class="shrink-0 text-sm font-medium">{{ __('text.selected_count', ['count' => count($selectedProjects)]) }}</span>
            </div>
            <div class="max-h-[45vh] space-y-3 overflow-y-auto pr-1">
                @forelse ($this->projects as $project)
                    <div wire:key="project-{{ $project->id }}" class="rounded-xl border border-neutral-200 p-4">
                        <label class="flex cursor-pointer items-start gap-3">
                            <input type="checkbox" wire:model.live="selectedProjects" value="{{ $project->id }}"
                                   class="mt-1 h-4 w-4 shrink-0">
                            <div class="min-w-0 flex-1">
                                <span class="block font-medium">{{ $project->name }}</span>
                                @if ($project->description)
                                    <span class="mt-1 block text-sm text-text-light">{{ $project->description }}</span>
                                @endif
                            </div>
                        </label>
                        @if (in_array($project->id, $selectedProjects))
                            <div class="mt-4 border-t border-neutral-100 pt-4">
                                <label for="weight-{{ $project->id }}"
                                       class="mb-2 block text-sm text-text-light">{{ __('title.weighting') }}</label>
                                <div class="flex items-center gap-2">
                                    <input id="weight-{{ $project->id }}" type="number" min="1" max="100"
                                           wire:model="projectWeights.{{ $project->id }}"
                                           class="w-24 rounded-lg border border-neutral-200 px-3 py-2 outline-none transition focus:border-main-red focus:ring-2 focus:ring-main-red/10"
                                           placeholder="{{ __('text.weight_placeholder') }}">
                                    <span class="text-sm text-text-light">%</span>
                                </div>
                                @error('projectWeights.' . $project->id)
                                <p class="mt-2 text-sm text-main-red">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="py-8 text-center text-sm text-text-light">{{ __('unavailable.project_notfound') }}</p>
                @endforelse
            </div>

            @error('selectedProjects')
            <p class="mt-4 text-sm text-main-red">{{ $message }}</p>
            @enderror
        </div>
    @endif
    <div class="mt-6 flex items-center gap-3 pt-5">
        @if ($step > 1)
            <button type="button" wire:click="previousStep"
                    class="btn-sec flex-1 sm:flex-none">{{ __('actions.back') }}</button>
        @endif
        @if ($step < 4)
            <button type="button" wire:click="nextStep"
                    class="btn-main flex-1 sm:ml-auto sm:flex-none">{{ __('actions.next') }}</button>
        @else
            <button type="button" wire:click="submit" wire:loading.attr="disabled"
                    class="btn-main flex-1 sm:ml-auto sm:flex-none">
                <span wire:loading.remove wire:target="submit">{{ __('actions.create_jiri') }}</span>
                <span wire:loading wire:target="submit">{{ __('text.creating') }}</span>
            </button>
        @endif
    </div>
</x-modals.base>
