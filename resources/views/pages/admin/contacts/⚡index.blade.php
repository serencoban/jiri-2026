<?php

use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

new #[Layout('layouts::admin', ['title' => 'Contacts'])] class extends Component
{
    use WithPagination;

    public string $contactSearch = '';
    public bool $showArchived = false;

    public function updatedContactSearch(): void
    {
        $this->resetPage();
    }

    public function updatedShowArchived(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function contacts()
    {
        return auth()
            ->user()
            ->contacts()
            ->when(
                $this->showArchived,
                fn ($query) => $query->whereNotNull('archived_at'),
                fn ($query) => $query->whereNull('archived_at')
            )
            ->when($this->contactSearch, function ($query) {
                $query->where(function ($query) {
                    $query
                        ->where('firstname', 'like', '%' . $this->contactSearch . '%')
                        ->orWhere('lastname', 'like', '%' . $this->contactSearch . '%')
                        ->orWhere('email', 'like', '%' . $this->contactSearch . '%');
                });
            })
            ->paginate(10);
    }

    public function archive(string $id): void
    {
        $contact = auth()->user()->contacts()->findOrFail($id);

        abort_if($contact->id === auth()->user()->contact_id, 403);

        $contact->update([
            'archived_at' => now(),
        ]);

        $this->refreshList();

        $this->dispatch('toast', message: __('text.contact_archived'), type: 'success');
    }

    public function restore(string $id): void
    {
        $contact = auth()->user()->contacts()->findOrFail($id);

        $contact->update([
            'archived_at' => null,
        ]);

        $this->refreshList();

        $this->dispatch('toast', message: __('text.contact_restored'), type: 'success');
    }

    #[On('item-deleted')]
    #[On('contact-created')]
    #[On('contact-updated')]
    public function refreshList(): void
    {
        $this->resetPage();
        unset($this->contacts);
    }
};

?>


<div>

    <div class="mb-8">
        <div class="mb-6">
            <h1 class="text-3xl font-semibold md:text-4xl">{{ __('title.contacts_list') }}</h1>
            <p class="mt-2 text-sm text-text-light">{{ $this->contacts->total() }} @choice('text.contacts_count', $this->contacts->total())</p>
        </div>

        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="w-full md:max-w-md">
                <x-generic.table.table-filter.search-input
                    id="contact-search"
                    :placeholder="__('text.search_contact')"
                    wire:model.live.debounce.300ms="contactSearch"
                />
            </div>
            <button type="button" @click="$dispatch('open-add-contact')" class="btn-main shrink-0">{{ __('actions.add_contact') }}</button>
        </div>
    </div>
    <livewire:modals.contacts.add-contact />
    <livewire:modals.contacts.edit-contact />
    <livewire:modals.delete-item />

    <div class="flex items-center gap-6 mb-6 border-b border-neutral-200">
        <button type="button" wire:click="$set('showArchived', false)" @class([
        'pb-3 text-sm font-medium border-b-2 transition',
        'border-main-red text-main-red' => !$showArchived,
        'border-transparent text-text-light' => $showArchived,
    ])>
            {{ __('text.active_contacts') }}
        </button>

        <button type="button" wire:click="$set('showArchived', true)" @class([
        'pb-3 text-sm font-medium border-b-2 transition',
        'border-main-red text-main-red' => $showArchived,
        'border-transparent text-text-light' => !$showArchived,
    ])>
            {{ __('text.archived_contacts') }}
        </button>
    </div>

    <div class="w-full md:table md:table-auto md:rounded-xl md:border md:border-neutral-200">
        <div class="hidden md:table-header-group font-semibold bg-light-white">
            <div class="table-row">
                <x-generic.table.header :title="__('table.photo')" />
                <x-generic.table.header :title="__('table.firstname')" />
                <x-generic.table.header :title="__('table.lastname')" />
                <x-generic.table.header :title="__('table.email')" />
                <x-generic.table.header :title="__('table.archive')" />
                <x-generic.table.header :title="__('table.actions')" />
            </div>
        </div>
        <x-admin.contacts.list :contacts="$this->contacts"/>
    </div>
    <div class="mt-8">
        {{ $this->contacts->links() }}
    </div>
</div>
