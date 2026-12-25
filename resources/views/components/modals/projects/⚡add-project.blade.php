<?php

use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component
{
    public bool $open = false;
    public string $name = '';
    public string $description = '';
    public string $brief_url = '';
    public array $tasks = [''];

    #[On('open-add-project')]
    public function open(): void
    {
        $this->open = true;
    }

    public function close(): void
    {
        $this->open = false;
    }

    public function addTask(): void
    {
        $this->tasks[] = '';
    }

    public function removeTask(int $index): void
    {
        unset($this->tasks[$index]);
        $this->tasks = array_values($this->tasks);
    }

    public function submit(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'brief_url' => ['required', 'url', 'max:255'],
            'tasks' => ['required', 'array', 'min:1'],
            'tasks.*' => ['required', 'string', 'max:255'],
        ]);

        $project = auth()->user()->projects()->create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'brief_url' => $validated['brief_url'],
        ]);

        foreach ($validated['tasks'] as $task) {
            $project->tasks()->create([
                'label' => $task,
            ]);
        }

        $this->reset([
            'name',
            'description',
            'brief_url',
        ]);

        $this->tasks = [''];
        $this->open = false;
        $this->dispatch('project-created');
    }
};

?>

<x-modals.base open="$wire.open">
    <form wire:submit="submit">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-semibold">{{ __('actions.add_project') }}</h2>
            <button type="button" wire:click="close" title="{{ __('actions.close_modal') }}" aria-label="{{ __('actions.close_modal') }}" class="flex h-9 w-9 items-center justify-center rounded-lg text-text-light transition hover:bg-neutral-100 hover:text-neutral-900">✕</button>
        </div>

        <div class="space-y-5">
            <x-generic.form.input
                :label="__('text.project_name')"
                name="name"
                id="name"
                :placeholder="__('text.project_name_placeholder')"
                wire:model="name"
            />

            <div>
                <label for="description" class="mb-2 block text-sm font-medium">{{ __('text.project_description') }}</label>
                <div class="rounded-xl border border-neutral-200 overflow-hidden">
                    <div class="flex flex-wrap gap-2 border-b border-neutral-200 bg-light-white p-2">
                        <button type="button" title="{{ __('actions.bold') }}" aria-label="{{ __('actions.bold') }}" class="rounded-lg px-3 py-1.5 text-sm font-semibold hover:bg-white">B</button>
                        <button type="button" title="{{ __('actions.italic') }}" aria-label="{{ __('actions.italic') }}" class="rounded-lg px-3 py-1.5 text-sm italic hover:bg-white">I</button>
                        <button type="button" title="{{ __('actions.underline') }}" aria-label="{{ __('actions.underline') }}" class="rounded-lg px-3 py-1.5 text-sm underline hover:bg-white">U</button>
                    </div>
                    <textarea wire:model="description" id="description" rows="6" class="w-full resize-none border-0 p-4 outline-none focus:ring-0" placeholder="{{ __('text.project_description_placeholder') }}"></textarea>
                </div>
                @error('description')
                <p class="mt-1 text-sm text-main-red">
                    {{ $message }}
                </p>
                @enderror
            </div>

            <x-generic.form.input
                :label="__('text.brief_url')"
                type="url"
                name="brief_url"
                id="brief_url"
                placeholder="https://..."
                wire:model="brief_url"
            />

            <div>
                <div class="mb-3 flex items-center justify-between">
                    <label class="text-sm font-medium">{{ __('text.project_tasks') }}</label>
                    <button type="button" wire:click="addTask" class="text-sm font-medium text-main-red">+ {{ __('actions.add_task') }}</button>
                </div>
                <div class="space-y-3">
                    @foreach ($tasks as $index => $task)
                        <div class="flex items-center gap-2">
                            <input type="text" wire:model="tasks.{{ $index }}" class="flex-1 rounded-xl border border-neutral-200 px-4 py-3 outline-none transition focus:border-main-red focus:ring-2 focus:ring-main-red/10" placeholder="{{ __('text.task_placeholder') }}">
                            @if(count($tasks) > 1)
                                <button type="button" wire:click="removeTask({{ $index }})" title="{{ __('actions.remove_task') }}" aria-label="{{ __('actions.remove_task') }}" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-main-red transition hover:bg-red-50">✕</button>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <button type="submit" class="btn-main mt-6 w-full">{{ __('actions.create_project') }}</button>
    </form>
</x-modals.base>

