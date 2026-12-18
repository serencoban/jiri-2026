<?php

use App\Models\Project;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

new #[Layout('layouts::admin', ['title' => 'Projets'])] class extends Component
{
    use WithPagination;

    public string $projectSearch = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function projects()
    {
        return auth()
            ->user()
            ->projects()
            ->when($this->projectSearch, function ($query) {
                $query->where(function ($query) {
                    $query
                        ->where('name', 'like', '%' . $this->projectSearch . '%')
                        ->orWhere('description', 'like', '%' . $this->projectSearch . '%');
                });
            })
            ->paginate(6);
    }

    #[On('item-deleted')]
    #[On('project-created')]
    #[On('project-updated')]
    public function refreshList(): void
    {
        $this->resetPage();
    }
};

?>

<div>
    <div class="mb-8">
        <div class="mb-6">
            <h1 class="text-3xl font-semibold md:text-4xl">{{ __('title.projects_list') }}</h1>
            <p class="mt-1 text-sm text-text-light">{{ $this->projects->total() }} @choice('text.assignment_count', $this->projects)</p>
        </div>
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="w-full md:max-w-md">
                <x-generic.table.table-filter.search-input
                    id="project-search"
                    placeholder="Rechercher un projet..."
                    wire:model.live.debounce.300ms="projectSearch"
                />
            </div>

            <button type="button" @click="$dispatch('open-add-project')" class="btn-main shrink-0">{{ __('actions.add_project') }}</button>
        </div>
    </div>
    <livewire:modals.projects.add-project />
    <livewire:modals.projects.edit-project />
    <livewire:modals.delete-item />

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($this->projects as $project)
            <x-generic.projects.card-project
                :project="$project"
            />
        @empty
            <div class="col-span-full p-8 text-center border border-neutral-200 rounded-2xl">
                <p class="text-text-light">
                    {{__('unavailable.project_notfound')}}
                </p>
            </div>
        @endforelse
    </div>
    <div class="mt-8">
        {{ $this->projects->links() }}
    </div>
</div>
