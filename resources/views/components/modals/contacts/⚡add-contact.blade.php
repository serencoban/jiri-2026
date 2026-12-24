<?php

use App\Models\Contact;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Image;

new class extends Component
{
    use WithFileUploads;

    public bool $open = false;
    public string $firstname = '';
    public string $lastname = '';
    public string $email = '';

    #[Validate('nullable|image|mimes:jpg,jpeg,png,webp|max:5120')]
    public $image = null;

    public function close()
    {
        $this->open = false;
    }

    #[On('open-add-contact')]
    public function open()
    {
        $this->open = true;
    }

    private function processAvatar(): string
    {
        $filename = (string) Str::uuid();
        $imageName = $filename . '.' . $this->image->extension();

        $originalPath = $this->image->storeAs(
            'avatars/original',
            $imageName,
            'local'
        );

        if ($originalPath === false) {
            throw new \RuntimeException('Unable to store original image.');
        }

        $original = Image::fromStorage($originalPath, 'local')->orient();

        foreach (config('avatars.sizes') as $name => $size) {
            $path = $original
                ->cover($size['w'], $size['h'])
                ->toWebp()
                ->quality($size['q'])
                ->storePubliclyAs(
                    'avatars/' . $name,
                    $filename . '.webp',
                    'public'
                );

            if ($path === false) {
                throw new \RuntimeException('Unable to store avatar.');
            }
        }

        return $imageName;
    }

    public function submit()
    {
        $validated = $this->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|unique:contacts,email',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120|dimensions:max_width=6000,max_height=6000',
        ]);

        $baseSlug = Str::slug($this->firstname . ' ' . $this->lastname);
        $slug = $baseSlug;
        $number = 2;

        while (Contact::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $number;
            $number++;
        }

        $validated['slug'] = $slug;
        $validated['image'] = $this->image ? $this->processAvatar() : null;

        auth()->user()->contacts()->create($validated);

        $this->reset(['firstname', 'lastname', 'email', 'image']);
        $this->open = false;
        $this->dispatch('contact-created');
    }
};
?>

<x-modals.base open="$wire.open">
    <form wire:submit="submit">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-semibold">{{ __('actions.add_contact') }}</h2>
            <button type="button" wire:click="close" class="flex h-9 w-9 items-center justify-center rounded-lg text-text-light transition hover:bg-neutral-100 hover:text-neutral-900">✕</button>
        </div>

        <div class="relative mx-auto w-fit">
            @if ($image && !$errors->has('image'))
                <img class="h-24 w-24 rounded-full object-cover sm:h-28 sm:w-28" src="{{ $image->temporaryUrl() }}" alt="Aperçu de la photo">
            @else
                <div class="flex h-24 w-24 items-center justify-center rounded-full bg-neutral-100 text-neutral-400 sm:h-28 sm:w-28">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a7 7 0 0 0-7-7h-2a7 7 0 0 0-7 7v2"/>
                        <circle cx="12" cy="6" r="4"/>
                    </svg>
                </div>
            @endif
            <label for="contact-image" class="absolute bottom-0 right-1 flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-main-red text-white transition hover:opacity-80">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
            </label>
            <input type="file" id="contact-image" wire:model="image" accept="image/jpeg,image/png,image/webp" class="hidden">
        </div>
        <p wire:loading wire:target="image" class="mt-2 w-full text-center text-sm text-text-light">Chargement de l'image...</p>
        @error('image')
        <p class="mt-2 text-center text-sm text-red-500">{{ $message }}</p>
        @enderror
        <div class="grid grid-cols-1 gap-4 mt-8 sm:grid-cols-2">
            <x-generic.form.input
                label="Nom"
                name="lastname"
                id="lastname"
                placeholder="ex: Doe"
                wire:model="lastname"
            />
            <x-generic.form.input
                label="Prénom"
                name="firstname"
                id="firstname"
                placeholder="ex: Jane"
                wire:model="firstname"
            />
        </div>
        <div class="mt-4">
            <x-generic.form.input
                label="Email"
                type="email"
                name="email"
                id="email"
                placeholder="ex: jane@doe.com"
                wire:model="email"
            />
        </div>
        <button type="submit" class="btn-main mt-6 w-full">{{ __('actions.create_contact') }}</button>
    </form>
</x-modals.base>
