@props([
    'contacts',
    'searchModel',
    'selectionModel',
    'selectedCount',
])
<div>
    <div class="mb-5">
        <x-generic.table.table-filter.search-input :id="'add-jiri-' . $searchModel" wire:model.live.debounce.300ms="{{ $searchModel }}"/>
    </div>

    <div class="mb-4 flex items-center justify-between gap-4">
        <span class="shrink-0 text-sm font-medium">{{ __('text.selected_count', ['count' => $selectedCount]) }}</span>
    </div>

    <div class="max-h-[45vh] space-y-2 overflow-y-auto pr-1">
        @forelse ($contacts as $contact)
            <label wire:key="{{ $selectionModel }}-{{ $contact->id }}" class="flex cursor-pointer items-center gap-3 rounded-xl border border-neutral-200 p-3 transition hover:bg-light-white">
                <input type="checkbox" wire:model.live="{{ $selectionModel }}" value="{{ $contact->id }}" class="h-4 w-4 shrink-0">
                <div class="min-w-0 flex-1">
                    <span class="block font-medium">{{ $contact->firstname }} {{ $contact->lastname }}</span>
                    <span class="block truncate text-sm text-text-light">{{ $contact->email }}</span>
                </div>
            </label>
        @empty
            <p class="py-8 text-center text-sm text-text-light">{{ __('unavailable.contact_notfound') }}</p>
        @endforelse
    </div>
</div>
