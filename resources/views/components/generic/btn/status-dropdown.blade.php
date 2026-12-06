@props([
    'status',
    'jiriId',
])

<div
    x-data="{ open: false }"
    class="relative inline-block w-40"
    @click.stop
    @keydown.escape.window="open = false"
>
    <button
        type="button"
        @click="open = !open"
        :aria-expanded="open"
        @class([
            'inline-flex w-full items-center justify-center gap-2 whitespace-nowrap rounded-lg border px-4 py-2 text-sm font-medium transition',
            'border-green-500 text-green-600 bg-green-50' => $status === 'ongoing',
            'border-main-red text-main-red' => $status === 'upcoming',
            'border-neutral-300 text-neutral-600 bg-neutral-50' => $status === 'finished',
        ])
    >
        <span>
            {{ match($status) {
                'ongoing' => 'En cours',
                'upcoming' => 'À venir',
                'finished' => 'Terminée',
                default => $status,
            } }}
        </span>
        <x-svg.arrow />
    </button>

    <div x-cloak x-show="open" x-transition @click.outside="open = false" class="absolute left-0 top-11 z-50 flex w-full flex-col overflow-hidden rounded-lg border border-neutral-200 bg-white shadow-lg">
        <button type="button" wire:click="updateStatus('{{ $jiriId }}', 'ongoing')" @click="open = false" class="flex w-full items-center justify-between px-4 py-3 text-left text-sm hover:bg-neutral-50">En cours<span class="h-2.5 w-2.5 rounded-full bg-green-500"></span></button>
        <button type="button" wire:click="updateStatus('{{ $jiriId }}', 'upcoming')" @click="open = false" class="flex w-full items-center justify-between px-4 py-3 text-left text-sm hover:bg-neutral-50">À venir<span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span></button>
        <button type="button" wire:click="updateStatus('{{ $jiriId }}', 'finished')" @click="open = false" class="flex w-full items-center justify-between px-4 py-3 text-left text-sm hover:bg-neutral-50">Terminée<span class="h-2.5 w-2.5 rounded-full bg-neutral-400"></span></button>
    </div>
</div>
