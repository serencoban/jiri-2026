<?php

use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    public bool $open = false;
    public string $contactId = '';
    public string $firstname = '';
    public string $lastname = '';
    public string $email = '';
    public ?string $currentImage = null;

    #[Validate('nullable|image|mimes:jpg,jpeg,png,webp|max:5120')]
    public $image = null;

    #[On('open-edit-contact')]
    public function open(string $id): void
    {
        $contact = auth()->user()->contacts()->findOrFail($id);
        $this->contactId = $contact->id;
        $this->firstname = $contact->firstname;
        $this->lastname = $contact->lastname;
        $this->email = $contact->email;
        $this->currentImage = $contact->image;
        $this->reset('image');
        $this->resetValidation();

        $this->open = true;
    }

    public function close(): void
    {
        $this->reset('image');
        $this->open = false;
    }

    private function processAvatar(): string
    {
        $filename = (string) Str::uuid();
        $imageName = $filename . '.' . $this->image->extension();
        $originalPath = $this->image->storeAs('avatars/original', $imageName, 'local');

        if ($originalPath === false) {
            throw new \RuntimeException('Unable to store original image.');
        }

        $original = Image::fromStorage($originalPath, 'local')->orient();

        foreach (config('avatars.sizes') as $name => $size) {
            $path = $original
                ->cover($size['w'], $size['h'])
                ->toWebp()
                ->quality($size['q'])
                ->storePubliclyAs('avatars/' . $name, $filename . '.webp', 'public');

            if ($path === false) {
                throw new \RuntimeException('Unable to store avatar.');
            }
        }

        return $imageName;
    }

    private function deleteAvatar(string $imageName): void
    {
        $filename = pathinfo($imageName, PATHINFO_FILENAME);

        Storage::disk('local')->delete('avatars/original/' . $imageName);

        foreach (config('avatars.sizes') as $name => $size) {
            Storage::disk('public')->delete('avatars/' . $name . '/' . $filename . '.webp');
        }
    }

    public function submit(): void
    {
        $contact = auth()->user()->contacts()->findOrFail($this->contactId);

        $validated = $this->validate([
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('contacts', 'email')->ignore($contact->id)],
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $oldImage = $contact->image;

        $validated['image'] = $this->image ? $this->processAvatar() : $oldImage;

        $contact->update($validated);

        if ($this->image && $oldImage) {
            $this->deleteAvatar($oldImage);
        }

        $this->close();
        $this->dispatch('contact-updated');
    }
};
?>

<x-modals.base open="$wire.open">
    <form wire:submit="submit">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-semibold">{{ __('actions.edit_contact') }}</h2>
            <button type="button" wire:click="close" class="flex h-9 w-9 items-center justify-center rounded-lg text-text-light transition hover:bg-neutral-100 hover:text-neutral-900" title="Fermer la fenêtre" aria-label="Fermer la fenêtre">✕</button>
        </div>
        <div class="relative mx-auto w-fit">
            @if ($image && !$errors->has('image'))
                <img class="h-24 w-24 rounded-full object-cover sm:h-28 sm:w-28" src="{{ $image->temporaryUrl() }}" alt="Aperçu de la photo">
            @else
                <x-generic.avatar :image="$currentImage" size="large" class="h-24 w-24 sm:h-28 sm:w-28"/>
            @endif
            <label for="edit-contact-image" class="absolute bottom-0 right-1 flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-main-red text-white transition hover:opacity-80">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m16 3 5 5M4 20l4-1L21 6l-4-4L4 15z"/>
                </svg>
            </label>
            <input type="file" id="edit-contact-image" wire:model="image" accept="image/jpeg,image/png,image/webp" class="hidden">
        </div>
        <p wire:loading wire:target="image" class="mt-2 text-center text-sm text-text-light">Chargement de l'image...</p>
        @error('image')
        <p class="mt-2 text-center text-sm text-red-500">{{ $message }}</p>
        @enderror
        <div class="grid grid-cols-1 gap-4 mt-8 sm:grid-cols-2">
            <x-generic.form.input label="Nom" name="lastname" id="edit-contact-lastname" placeholder="ex: Doe" wire:model="lastname"/>
            <x-generic.form.input label="Prénom" name="firstname" id="edit-contact-firstname" placeholder="ex: Jane" wire:model="firstname"/>
        </div>
        <div class="mt-4">
            <x-generic.form.input label="Email" type="email" name="email" id="edit-contact-email" placeholder="ex: jane@doe.com" wire:model="email"/>
        </div>
        <button type="submit" class="btn-main mt-6 w-full">{{ __('actions.update_contact') }}</button>
    </form>
</x-modals.base>
