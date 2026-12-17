<?php

use App\Models\Contact;
use App\Models\Jiri;
use App\Models\Project;
use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component {

    public bool $open = false;
    public string $type = '';
    public string $id = '';

    private const MAP = [ // Tableau qui fait le lien entre une clé et la classe Eloquent correspondante.
        'jiri' => Jiri::class,
        'contact' => Contact::class,
        'project' => Project::class,
    ];

    #[On('open-delete-item')]
    public function open(string $type, string $id): void
    {
        $this->type = $type;
        $this->id = $id;
        $this->open = true;
    }

    public function close(): void
    {
        $this->open = false;
    }

    public function delete(): void // Méthode appelée par Livewire quand on fait wire:click="delete"
    {
        $modelClass = self::MAP[$this->type]; // On regarde dans MAP quelle classe correspond au type reçu.
        $item = $modelClass::where('user_id', auth()->id())->findOrFail($this->id); // On utilise la classe récupérée pour chercher l'élément en DB.
        $item->delete();  // Supprime l'élément trouvé dans la base de données.
        $this->close();
        $this->dispatch('item-deleted');
    }

    public function edit(): void
    {
        $this->dispatch('open-edit-' . $this->type, id: $this->id);
    }
};

?>

<x-modals.base open="$wire.open">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-semibold">Confirmer la suppression</h2>
        <button type="button" wire:click="close" class="flex h-9 w-9 items-center justify-center rounded-lg text-text-light hover:bg-neutral-100" title="Fermer la fenêtre" aria-label="Fermer la fenêtre">✕</button>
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
        <button type="button" wire:click="delete" wire:loading.attr="disabled" wire:target="delete" class="btn-main w-full">Supprimer</button>
    </div>
</x-modals.base>
