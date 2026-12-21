@props([
    'id',
    'image',
    'contact',
    'seen_count' => 0,
    'seen_total' => 0,
    'seen_type' => 'évaluateurs',
    'href',
    'jiriId',
    'role',
    'isOwner'=>false

])

<div class="relative h-full">
    <a href="{{ $href }}" class="block h-full">
        <div class="flex h-full flex-col items-center justify-center rounded-2xl border border-neutral-200 bg-white p-5 text-center transition hover:border-neutral-300 hover:bg-light-white">
            @if ($isOwner)
                <span class="absolute left-3 top-3 rounded-md bg-main-red/10 px-2 py-1 text-xs font-medium text-main-red">{{ __('text.you') }}</span>
            @endif
            <img class="mb-3 h-16 w-16 rounded-full object-cover" src="{{ asset('storage/cat3.jpg') }}" alt="Photo de {{ $contact }}">
            <span class="max-w-full truncate text-lg font-semibold">{{ $contact }}</span>
                <span class="mt-1 text-sm text-text-light">{{ $seen_count }}/{{ $seen_total }} {{ $seen_type }}</span>
        </div>
    </a>

    <div class="absolute top-3 right-3" @click.stop>
        <livewire:generic.btn.attendance-actions
            :id="$id"
            :jiri-id="$jiriId"
            :role="$role"  />
    </div>
</div>
