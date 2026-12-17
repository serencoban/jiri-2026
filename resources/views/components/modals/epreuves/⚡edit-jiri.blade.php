<?php

use App\Models\Jiri;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component
{
    public bool $open = false;
    public string $jiriId = '';
    public string $name = '';
    public string $date = '';
    public string $beginsAt = '';
    public string $endsAt = '';

    #[On('open-edit-jiri')]
    public function open(string $id): void
    {
        $jiri = auth()->user()->jiris()->findOrFail($id);

        $this->jiriId = $jiri->id;
        $this->name = $jiri->name;
        $this->date = $jiri->date;
        $this->beginsAt = substr($jiri->begins_at, 0, 5);
        $this->endsAt = substr($jiri->ends_at, 0, 5);

        $this->resetValidation();
        $this->open = true;
    }

    public function close(): void
    {
        $this->open = false;
    }

    public function submit(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'beginsAt' => ['required', 'date_format:H:i'],
            'endsAt' => ['required', 'date_format:H:i', 'after:beginsAt'],
        ]);

        $jiri = auth()->user()->jiris()->findOrFail($this->jiriId);

        $slug = $jiri->slug;

        if ($jiri->name !== $this->name) {
            $slug = Str::slug($this->name);
            $number = 2;

            while (Jiri::where('slug', $slug)->where('id', '!=', $jiri->id)->exists()) {
                $slug = Str::slug($this->name) . '-' . $number;
                $number++;
            }
        }

        $jiri->update([
            'name' => $this->name,
            'date' => $this->date,
            'begins_at' => $this->beginsAt,
            'ends_at' => $this->endsAt,
            'slug' => $slug,
        ]);

        $this->close();
        $this->dispatch('jiri-updated');
    }
};

?>

<x-modals.base open="$wire.open">
    <form wire:submit="submit">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-semibold">{{ __('actions.edit_jiri') }}</h2>
            <button type="button" wire:click="close" class="flex h-9 w-9 items-center justify-center rounded-lg text-text-light transition hover:bg-neutral-100 hover:text-neutral-900" title="Fermer la fenêtre" aria-label="Fermer la fenêtre">✕</button>
        </div>
        <div class="space-y-5">
            <div>
                <label for="edit-jiri-name" class="mb-2 block text-sm font-medium">Nom de l'épreuve</label>
                <input id="edit-jiri-name" type="text" wire:model="name" class="w-full rounded-xl border border-neutral-200 bg-white px-4 py-3 outline-none transition focus:border-main-red focus:ring-2 focus:ring-main-red/10" placeholder="Design Web - Juin 2027">
                @error('name')
                <p class="mt-1 text-sm text-main-red">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="edit-jiri-date" class="mb-2 block text-sm font-medium">Date</label>
                <input id="edit-jiri-date" type="date" wire:model="date" class="w-full rounded-xl border border-neutral-200 bg-white px-4 py-3 outline-none transition focus:border-main-red focus:ring-2 focus:ring-main-red/10">
                @error('date')
                <p class="mt-1 text-sm text-main-red">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="edit-jiri-begins" class="mb-2 block text-sm font-medium">Heure de début</label>
                    <input id="edit-jiri-begins" type="time" wire:model="beginsAt" class="w-full rounded-xl border border-neutral-200 bg-white px-4 py-3 outline-none transition focus:border-main-red focus:ring-2 focus:ring-main-red/10">
                    @error('beginsAt')
                    <p class="mt-1 text-sm text-main-red">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="edit-jiri-ends" class="mb-2 block text-sm font-medium">Heure de fin</label>
                    <input id="edit-jiri-ends" type="time" wire:model="endsAt" class="w-full rounded-xl border border-neutral-200 bg-white px-4 py-3 outline-none transition focus:border-main-red focus:ring-2 focus:ring-main-red/10">
                    @error('endsAt')
                    <p class="mt-1 text-sm text-main-red">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        <button type="submit" class="btn-main mt-6 w-full">{{ __('actions.update_jiri') }}</button>
    </form>
</x-modals.base>
