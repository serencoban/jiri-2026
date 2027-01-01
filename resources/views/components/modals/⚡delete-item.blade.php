<?php

use App\Models\Contact;
use App\Models\Jiri;
use App\Models\Project;
use Livewire\Attributes\On;
use Livewire\Component;
use Illuminate\Support\Facades\Gate;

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
        abort_unless(isset(self::MAP[$type]), 400);

        $modelClass = self::MAP[$type];
        $item = $modelClass::findOrFail($id);
        if (!$this->canDelete($item)) {
            return;
        }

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
        abort_unless(isset(self::MAP[$this->type]), 400);

        $modelClass = self::MAP[$this->type]; // On regarde dans MAP quelle classe correspond au type reçu.
        $item = $modelClass::findOrFail($this->id);// On utilise la classe récupérée pour chercher l'élément en DB.

        if (!$this->canDelete($item)) {
            $this->close();
            return;
        }

        $item->delete();  // Supprime l'élément trouvé dans la base de données.
        $this->close();
        $this->dispatch('item-deleted');
    }

    private function canDelete($item): bool
    {
        $response = Gate::inspect('delete', $item);

        if ($response->allowed()) {
            return true;
        }

        if ($response->message()) {
            $this->dispatch('toast',
                message: $response->message(),
                type: 'error'
            );

            return false;
        }

        abort(403);
    }

    public function edit(): void
    {
        abort_unless(isset(self::MAP[$this->type]), 400);
        $this->dispatch('open-edit-' . $this->type, id: $this->id);
    }
};

?>
<x-modals.base open="$wire.open">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-semibold">{{ __('title.confirm_delete') }}</h2>
        <button type="button" wire:click="close" class="flex h-9 w-9 items-center justify-center rounded-lg text-text-light hover:bg-neutral-100" title="{{ __('actions.close_modal') }}" aria-label="{{ __('actions.close_modal') }}">✕</button>
    </div>

    <p class="text-text-light text-left">
        {{ __('text.confirm_delete', ['item' => match($type) {
            'jiri' => __('text.delete_jiri_item'),
            'contact' => __('text.delete_contact_item'),
            'project' => __('text.delete_project_item'),
            default => __('text.delete_default_item'),
        }]) }}
    </p>

    <div class="grid grid-cols-2 gap-3 mt-8">
        <button type="button" wire:click="close" class="btn-sec w-full">{{ __('actions.cancel') }}</button>
        <button type="button" wire:click="delete" wire:loading.attr="disabled" wire:target="delete" class="btn-main w-full">{{ __('actions.delete') }}</button>
    </div>
</x-modals.base>
