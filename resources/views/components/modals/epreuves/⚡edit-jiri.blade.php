<?php

use App\Models\Jiri;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;
use Illuminate\Support\Facades\Gate;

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
        $jiri = Jiri::findOrFail($id);
        Gate::authorize('update', $jiri);

        $this->jiriId = $jiri->id;
        $this->name = $jiri->name;
        $this->date = substr( $jiri->date, 0, 10);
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
        $jiri = Jiri::findOrFail($this->jiriId);
        Gate::authorize('update', $jiri);

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date_format:Y-m-d'],
            'beginsAt' => ['required', 'date_format:H:i'],
            'endsAt' => ['required', 'date_format:H:i', 'after:beginsAt'],
        ]);

        $slug = $jiri->slug;

        if ($jiri->name !== $this->name) {
            $baseSlug = Str::slug($this->name);
            $slug = $baseSlug;
            $number = 2;

            while (Jiri::where('slug', $slug)
                ->where('id', '!=', $jiri->id)
                ->exists()) {
                $slug = $baseSlug . '-' . $number;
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
            <x-generic.form.input
                :label="__('text.jiri_name')"
                name="name"
                id="edit-jiri-name"
                :placeholder="__('text.jiri_name_placeholder')"
                wire:model="name"
            />
            <x-generic.form.input
                :label="__('table.date')"
                name="date"
                id="edit-jiri-date"
                type="date"
                wire:model="date"
            />
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <x-generic.form.input
                    :label="__('table.begins_at')"
                    name="beginsAt"
                    id="edit-jiri-begins"
                    type="time"
                    wire:model="beginsAt"
                />
                <x-generic.form.input
                    :label="__('table.ends_at')"
                    name="endsAt"
                    id="edit-jiri-ends"
                    type="time"
                    wire:model="endsAt"
                />
            </div>
        </div>
        <button type="submit" class="btn-main mt-6 w-full">{{ __('actions.update_jiri') }}</button>
    </form>
</x-modals.base>
