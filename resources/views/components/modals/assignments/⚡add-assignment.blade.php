<?php

use Livewire\Attributes\Computed;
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

        $existingWeight = $jiri->projects()->sum('assignments.weight');

        $newWeight = array_sum(array_column($projects, 'weight'));

        if ($existingWeight + $newWeight > 100) {
            $this->addError('selectedProjects', __('validation.total_weight'));

            return;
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
        <h2 class="text-2xl font-semibold">{{ __('title.add_assignments') }}</h2>
        <button type="button" wire:click="close" title="{{ __('actions.close_modal') }}" aria-label="{{ __('actions.close_modal') }}" class="flex h-9 w-9 items-center justify-center rounded-lg text-text-light transition hover:bg-neutral-100 hover:text-neutral-900">✕</button>
    </div>

    <x-generic.table.table-filter.search-input
        id="assignment-modal-search"
        :placeholder="__('text.search_project')"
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
                @if (in_array($project->id, $selectedProjects))
                    <div class="mt-4 border-t border-neutral-200 pt-3">
                        <label for="weight-{{ $project->id }}" class="mb-2 block text-sm font-medium">{{ __('title.assignment_weight') }}</label>
                        <div class="flex items-center gap-2">
                            <input
                                type="number"
                                id="weight-{{ $project->id }}"
                                wire:model="weights.{{ $project->id }}"
                                min="1"
                                max="100"
                                placeholder="{{ __('text.weight_placeholder') }}"
                                class="w-24 rounded-lg border border-neutral-200 px-3 py-2 text-sm outline-none focus:border-main-red focus:ring-1 focus:ring-main-red"
                            >
                            <span class="text-sm text-text-light">%</span>
                        </div>
                        @error('weights.' . $project->id)
                        <p class="mt-2 text-sm text-main-red">
                            {{ $message }}
                        </p>
                        @enderror
                    </div>
                @endif
            </div>
        @empty
            <p class="py-6 text-center text-sm text-text-light">{{ __('unavailable.project_notfound') }}</p>
        @endforelse

    </div>
    @error('selectedProjects')
    <p class="mt-2 text-sm text-main-red">
        {{ $message }}
    </p>
    @enderror
    <button
        type="button"
        wire:click="submit"
        wire:loading.attr="disabled"
        wire:target="submit"
        title="{{ __('actions.add_selected_assignments') }}"
        class="btn-main mt-6 w-full disabled:cursor-not-allowed disabled:opacity-50"
        @disabled(empty($selectedProjects))
    >
        {{ __('actions.add_assignments') }}
    </button>
</x-modals.base>
