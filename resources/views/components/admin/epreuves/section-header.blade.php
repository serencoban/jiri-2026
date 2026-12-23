@props([
    'title',
    'count',
    'countLabel',
    'searchModel',
    'searchId',
    'searchPlaceholder',
    'event',
    'buttonLabel',
])

<div class="flex flex-col gap-4 mb-6 md:flex-row md:items-center md:justify-between">
    <div>
        <h2 class="text-2xl font-semibold md:text-3xl">{{ $title }}</h2>
        <p class="mt-1 text-sm text-text-light">{{ $count }} @choice($countLabel, $count)</p>
    </div>
    <div class="flex items-center gap-3 md:w-auto">
        <div class="min-w-0 flex-1 md:w-80 md:flex-none">
            <x-generic.table.table-filter.search-input :id="$searchId" :placeholder="$searchPlaceholder" wire:model.live.debounce.300ms="{{ $searchModel }}"/>
        </div>
        <button type="button" @click="$dispatch('{{ $event }}')" class="btn-main shrink-0">
            <span class="sm:hidden">+</span>
            <span class="hidden sm:inline">{{ $buttonLabel }}</span>
        </button>
    </div>
</div>
