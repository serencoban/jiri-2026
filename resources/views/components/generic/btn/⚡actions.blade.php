<?php

use App\Models\Contact;
use App\Models\Jiri;
use App\Models\Project;
use Livewire\Component;

new class extends Component {

    public string $type;
    public string $id;
    public bool $showConfirmation = false;

    private const MAP = [ // Tableau qui fait le lien entre une clé et la classe Eloquent correspondante.
        'jiri' => Jiri::class,
        'contact' => Contact::class,
        'project' => Project::class,
    ];

    public function confirmDelete(): void
    {
        $this->showConfirmation = true;
    }

    public function close(): void
    {
        $this->showConfirmation = false;
    }

    public function delete(): void // Méthode appelée par Livewire quand on fait wire:click="delete"
    {
        $modelClass = self::MAP[$this->type]; // On regarde dans MAP quelle classe correspond au type reçu.
        $item = $modelClass::where('user_id', auth()->id())->findOrFail($this->id); // On utilise la classe récupérée pour chercher l'élément en DB.
        $item->delete();  // Supprime l'élément trouvé dans la base de données.
        $this->redirect(url()->previous());
    }
};

?>

<div>
    <div class="relative inline-block text-center" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
        <button type="button" class="inline-flex items-center justify-center cursor-pointer" @click.stop="open = !open">
            <x-svg.actions />
        </button>

        <div x-cloak x-show="open" x-transition class="absolute right-0 top-full mt-1 z-50 min-w-36 overflow-hidden rounded-lg border border-neutral-200 bg-white shadow-lg" @click.stop>
            <a href="#" class="block w-full px-4 py-3 text-left text-sm hover:bg-neutral-50">Modifier</a>
            <button type="button" wire:click="confirmDelete" @click="open = false" class="block w-full px-4 py-3 text-left text-sm hover:bg-neutral-50">Supprimer</button>
        </div>
    </div>

    <x-modals.base open="$wire.showConfirmation">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-semibold">Confirmer la suppression</h2>
            <button type="button" wire:click="close" class="flex h-9 w-9 items-center justify-center rounded-lg text-text-light hover:bg-neutral-100">✕</button>
        </div>
        <p class="text-text-light text-left">
            Êtes-vous sûr de vouloir supprimer {{ match($type) {
                    'jiri' => 'cette épreuve',
                    'contact' => 'ce contact',
                    'project' => 'ce projet',
                    default => 'cet élément',
                } }} ?
        </p>
        <div class="grid grid-cols-2 gap-3 mt-8">
            <button type="button" wire:click="close" class="btn-sec w-full">Annuler</button>
            <button type="button" wire:click="delete" wire:loading.attr="disabled" class="btn-main w-full">Supprimer</button>
        </div>
    </x-modals.base>
</div>
