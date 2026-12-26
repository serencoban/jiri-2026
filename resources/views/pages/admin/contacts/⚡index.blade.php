<?php

use App\Models\Contact;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

new #[Layout('layouts::admin', ['title' => 'Contacts'])] class extends Component
{
    use WithPagination;

    public string $contactSearch = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function contacts()
    {
        return auth()
            ->user()
            ->contacts()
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

    <div class="w-full md:table md:table-auto md:rounded-xl md:border md:border-neutral-200">
        <div class="hidden md:table-header-group font-semibold bg-light-white">
            <div class="table-row">
                <x-generic.table.header :title="__('table.photo')" />
                <x-generic.table.header :title="__('table.firstname')" />
                <x-generic.table.header :title="__('table.lastname')" />
                <x-generic.table.header :title="__('table.email')" />
                <x-generic.table.header :title="__('table.actions')" />
            </div>
        </div>
        <x-admin.contacts.list :contacts="$this->contacts"/>
    </div>
    <div class="mt-8">
        {{ $this->contacts->links() }}
    </div>
</div>
