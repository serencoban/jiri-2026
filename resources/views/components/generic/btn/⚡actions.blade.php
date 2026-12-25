<?php

use Livewire\Component;

new class extends Component {

    public string $type;
    public string $id;

    public function edit(): void
    {
        $this->dispatch('open-edit-' . $this->type, id: $this->id);
    }

    public function confirmDelete(): void
    {
        $this->dispatch('open-delete-item', type: $this->type, id: $this->id);
    }
};

?>

<div class="relative inline-block text-center" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
    <button type="button" class="inline-flex items-center justify-center cursor-pointer" @click.stop="open = !open" :aria-expanded="open" title="{{ __('actions.show_actions') }}" aria-label="{{ __('actions.show_actions') }}">
        <x-svg.actions />
    </button>

    <div x-cloak x-show="open" x-transition class="absolute right-0 top-full z-50 min-w-36 overflow-hidden rounded-lg border border-neutral-200 bg-white shadow-lg" @click.stop>
        <button type="button" wire:click="edit" @click="open = false" class="block w-full px-4 py-3 text-left text-sm hover:bg-neutral-50" title="{{ __('actions.edit') }}">{{ __('actions.edit') }}</button>
        <button type="button" wire:click="confirmDelete" @click="open = false" class="block w-full px-4 py-3 text-left text-sm hover:bg-neutral-50" title="{{ __('actions.delete') }}">{{ __('actions.delete') }}</button>
    </div>
</div>
