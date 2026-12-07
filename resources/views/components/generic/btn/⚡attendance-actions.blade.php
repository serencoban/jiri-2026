<?php

use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component {

    public string $jiriId;
    public string $id;

    public function delete(): void
    {
        $jiri = auth()->user()->jiris()->findOrFail($this->jiriId);
        $jiri->contacts()->detach($this->id);
        $this->dispatch('contact-updated');
    }
};

?>

<div class="relative inline-block text-center" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
    <button type="button" class="inline-flex items-center justify-center cursor-pointer" @click.stop="open = true" :aria-expanded="open">
        <x-svg.actions />
    </button>
    <div x-cloak x-show="open" x-transition class="absolute right-0 top-full mt-1 z-50 min-w-36 overflow-hidden rounded-lg border border-neutral-200 bg-white shadow-lg" @click.stop>
        <button type="button" wire:click="delete" wire:confirm="Retirer ce contact de l'épreuve ?" class="block w-full px-4 py-3 text-left text-sm hover:bg-neutral-50">Retirer</button>
    </div>
</div>
