<?php

use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component
{
    public bool $open = false;
    public string $contactId = '';
    public string $firstname = '';
    public string $lastname = '';
    public string $email = '';

    #[On('open-edit-contact')]
    public function open(string $id): void
    {
        $contact = auth()->user()->contacts()->findOrFail($id);
        $this->contactId = $contact->id;
        $this->firstname = $contact->firstname;
        $this->lastname = $contact->lastname;
        $this->email = $contact->email;
        $this->resetValidation();
        $this->open = true;
    }

    public function close(): void
    {
        $this->open = false;
    }

    public function submit(): void
    {
        $contact = auth()->user()->contacts()->findOrFail($this->contactId);

        $validated = $this->validate([
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('contacts', 'email')->ignore($contact->id)],
        ]);

        $contact->update($validated);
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
            <img class="h-24 w-24 rounded-full object-cover sm:h-28 sm:w-28" src="{{ asset('storage/cat1.jpg') }}" alt="">
            <span class="absolute bottom-0 right-1 h-7 w-7 rounded-full bg-main-red"></span>
        </div>
        <div class="grid grid-cols-1 gap-4 mt-8 sm:grid-cols-2">
            <x-generic.form.input label="Nom" name="lastname" id="edit-contact-lastname" placeholder="ex: Doe" wire:model="lastname" />
            <x-generic.form.input label="Prénom" name="firstname" id="edit-contact-firstname" placeholder="ex: Jane" wire:model="firstname" />
        </div>
        <div class="mt-4">
            <x-generic.form.input label="Email" type="email" name="email" id="edit-contact-email" placeholder="ex: jane@doe.com" wire:model="email" />
        </div>
        <button type="submit" class="btn-main mt-6 w-full">{{ __('actions.update_contact') }}</button>
    </form>
</x-modals.base>
