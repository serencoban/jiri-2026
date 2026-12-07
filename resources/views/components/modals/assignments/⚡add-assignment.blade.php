<?php

use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component {

    public bool $open = false;
    public string $jiriId;

    public string $search = '';
    public array $selectedProjects = [];
    public array $weights = [];

    #[On('open-add-assignment')]
    public function open(): void
    {
        $this->reset('search', 'selectedProjects', 'weights');
        $this->resetValidation();
        $this->open = true;
    }

    public function close(): void
    {
        $this->open = false;
    }

    #[Computed]
    public function projects()
    {
        $jiri = auth()->user()->jiris()->findOrFail($this->jiriId);

        return auth()->user()->projects()
            ->whereNotIn('projects.id', $jiri->projects()->pluck('projects.id'))
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query
                        ->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%');
                });
            })
            ->get();
    }

    public function submit(): void
    {
        $this->validate([
            'selectedProjects' => ['required', 'array', 'min:1'],
            'selectedProjects.*' => ['required', 'uuid'],
        ]);

        $jiri = auth()->user()->jiris()->findOrFail($this->jiriId);

        $availableProjects = auth()->user()->projects()
            ->whereIn('projects.id', $this->selectedProjects)
            ->whereNotIn('projects.id', $jiri->projects()->pluck('projects.id'))
            ->get();

        $projects = [];

        foreach ($availableProjects as $project) {
            $this->validate([
                'weights.' . $project->id => ['required', 'numeric', 'min:1', 'max:100'],
            ]);

            $projects[$project->id] = [
                'weight' => $this->weights[$project->id],
            ];
        }

        $jiri->projects()->attach($projects);

        $this->reset('search', 'selectedProjects', 'weights');
        $this->open = false;

        $this->dispatch('assignment-added');
    }
};

?>

<x-modals.base open="$wire.open">

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-semibold">Ajouter des devoirs</h2>
        <button type="button" wire:click="close" class="flex h-9 w-9 items-center justify-center rounded-lg text-text-light transition hover:bg-neutral-100 hover:text-neutral-900">✕</button>
    </div>

    <x-generic.table.table-filter.search-input
        id="assignment-modal-search"
        placeholder="Rechercher un projet..."
        wire:model.live.debounce.300ms="search"
    />

    <div class="mt-4 max-h-[50vh] space-y-2 overflow-y-auto">
        @forelse ($this->projects as $project)
            <div wire:key="assignment-{{ $project->id }}" class="rounded-xl border border-neutral-200 p-3 transition hover:bg-light-white">
                <label class="flex cursor-pointer items-center gap-3">
                    <input type="checkbox" wire:model.live="selectedProjects" value="{{ $project->id }}">
                    <div class="min-w-0 flex-1">
                        <span class="block font-medium">{{ $project->name }}</span>
                        <span class="block truncate text-sm text-text-light">{{ $project->description }}</span>
                    </div>
                </label>
            </div>

        @empty

            <p class="py-6 text-center text-sm text-text-light">
                Aucun projet disponible.
            </p>

        @endforelse

    </div>

    <button type="button" wire:click="submit" wire:loading.attr="disabled" class="btn-main mt-6 w-full" @disabled(empty($selectedProjects))>
        Ajouter les devoirs
    </button>

</x-modals.base>
