<?php

use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component {

    public bool $open = false;
    public string $jiriId;
    public string $projectId = '';
    public string $weight = '';

    #[On('open-edit-assignment')]
    public function open(string $projectId): void
    {
        $jiri = auth()->user()->jiris()->findOrFail($this->jiriId);
        $project = $jiri->projects()->findOrFail($projectId);
        $this->projectId = $project->id;
        $this->weight = $project->pivot->weight;
        $this->resetValidation();
        $this->open = true;
    }

    public function close(): void
    {
        $this->open = false;
    }

    public function submit(): void
    {
        $this->validate(['weight' => ['required', 'numeric', 'min:1', 'max:100'],]);
        $jiri = auth()->user()->jiris()->findOrFail($this->jiriId);
        $project = $jiri->projects()->findOrFail($this->projectId);
        $existingWeight = $jiri->projects()->sum('assignments.weight');
        $newWeight = $existingWeight - $project->pivot->weight + $this->weight;

        if ($newWeight > 100) {
            $this->addError('weight', __('validation.total_weight'));
            return;
        }

        $jiri->projects()->updateExistingPivot($this->projectId, [
            'weight' => $this->weight,
        ]);
        $this->close();
        $this->dispatch('assignment-updated');
    }
};

?>
<x-modals.base open="$wire.open">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-semibold">{{ __('actions.edit_weight') }}</h2>
        <button type="button" wire:click="close" title="{{ __('actions.close_modal') }}" aria-label="{{ __('actions.close_modal') }}" class="flex h-9 w-9 items-center justify-center rounded-lg text-text-light transition hover:bg-neutral-100 hover:text-neutral-900">✕</button>
    </div>

    <div>
        <label for="edit-weight" class="mb-2 block text-sm font-medium">{{ __('title.assignment_weight') }}</label>
        <div class="flex items-center gap-2">
            <input type="number" id="edit-weight" wire:model="weight" min="1" max="100" placeholder="{{ __('text.weight_placeholder') }}" class="w-24 rounded-lg border border-neutral-200 px-3 py-2 text-sm outline-none focus:border-main-red focus:ring-1 focus:ring-main-red">
            <span class="text-sm text-text-light">%</span>
        </div>

        @error('weight')
        <p class="mt-2 text-sm text-main-red">{{ $message }}</p>
        @enderror
    </div>
    <button type="button" wire:click="submit" wire:loading.attr="disabled" wire:target="submit" title="{{ __('actions.edit_assignment_weight') }}" class="btn-main mt-6 w-full disabled:cursor-not-allowed disabled:opacity-50">{{ __('actions.save') }}</button>
</x-modals.base>
