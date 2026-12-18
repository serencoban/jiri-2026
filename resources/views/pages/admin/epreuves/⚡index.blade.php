<?php

use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use App\Models\Jiri;

new #[Layout('layouts::admin', ['title' => 'Épreuves'])] class extends Component
{
    use WithPagination;

    public string $jiriSearch = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function jiris()
    {
        return auth()
            ->user()
            ->jiris()
            ->when($this->jiriSearch, function ($query) {
                $query->where('name', 'like', '%' . $this->jiriSearch . '%');
            })
            ->paginate(10);
    }

    #[On('jiri-created')]
    #[On('jiri-updated')]
    public function refreshJiris(): void
    {
        $this->resetPage();
    }

    public function updateStatus(string $jiriId, string $status): void
    {
        $jiri = auth()->user()->jiris()->findOrFail($jiriId);

        $jiri->update([
            'status' => $status,
        ]);
    }
    #[On('item-deleted')]
    public function refreshList(): void
    {
        $this->resetPage();
    }
};

?>

<div>
    <div class="mb-8">
        <div class="flex items-end justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-semibold md:text-4xl">{{ __('title.epreuves') }}</h1>
                <p class="mt-2 text-sm text-text-light">{{ $this->jiris->total() }} @choice('text.jiri_count', $this->jiris)</p>
            </div>
        </div>

        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-8">
            <div class="w-full md:max-w-md">
                <x-generic.table.table-filter.search-input
                    id="jiri-search"
                    placeholder="Rechercher une épreuve..."
                    wire:model.live.debounce.300ms="jiriSearch"
                />
            </div>

            <button type="button" @click="$dispatch('open-add-jiri')" class="btn-main shrink-0">{{ __('actions.add_jiri') }}</button>
        </div>
    </div>

    <livewire:modals.epreuves.add-jiri />
    <livewire:modals.epreuves.edit-jiri />
    <livewire:modals.delete-item />

    <div class="w-full md:table md:table-auto md:rounded-xl md:border md:border-neutral-200">
        <div class="hidden md:table-header-group font-semibold bg-light-white">
            <div class="table-row">
                <x-generic.table.header title="Nom" />
                <x-generic.table.header title="Date" />
                <x-generic.table.header title="Heure de début" />
                <x-generic.table.header title="Heure de fin" />
                <x-generic.table.header title="Statuts" />
                <x-generic.table.header title="Actions" />
            </div>
        </div>
        <x-admin.epreuves.list :jiris="$this->jiris" />
    </div>
    <div class="mt-8">
        {{ $this->jiris->links() }}
    </div>
</div>
