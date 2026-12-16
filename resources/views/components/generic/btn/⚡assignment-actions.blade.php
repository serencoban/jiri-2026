<?php

use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component {

    public string $jiriId;
    public string $id;

    public function delete(): void
    {
        $jiri = auth()->user()->jiris()->findOrFail($this->jiriId);
        $jiri->projects()->detach($this->id);
        $this->dispatch('assignment-removed');
    }
};

?>

<div class="relative inline-block text-center" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
    <button type="button" class="inline-flex cursor-pointer items-center justify-center" @click.stop="open = !open" :aria-expanded="open" title="Afficher les actions" aria-label="Afficher les actions">
        <x-svg.actions />
    </button>

    <div x-cloak x-show="open" x-transition class="absolute right-0 top-full z-50 min-w-44 overflow-hidden rounded-lg border border-neutral-200 bg-white shadow-lg" @click.stop>
        <button type="button" wire:click="delete" class="block w-full px-4 py-3 text-left text-sm hover:bg-neutral-50" title="Retirer ce participant">Retirer</button>
    </div>
</div>
