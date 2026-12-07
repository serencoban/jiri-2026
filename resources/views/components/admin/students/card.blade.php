@props([
    'id',
    'image',
    'contact',
    'seen_count' => 0,
    'seen_type' => 'évaluateurs',
    'href',
    'jiriId',
    'role',
])

<div class="relative h-full">
    <a href="{{ $href }}" class="block h-full">
        <div class="flex h-full flex-col items-center justify-center rounded-2xl border border-neutral-200 bg-white p-5 text-center transition hover:border-neutral-300 hover:bg-light-white">
            <img class="mb-3 h-16 w-16 rounded-full object-cover" src="{{ asset('storage/cat3.jpg') }}" alt="Photo de {{ $contact }}">
            <span class="max-w-full truncate text-lg font-semibold">{{ $contact }}</span>
            <span class="mt-1 text-sm text-text-light">{{ $seen_count }}/10 {{ $seen_type }}</span>
        </div>
    </a>

    <div class="absolute top-3 right-3" @click.stop>
        <livewire:generic.btn.attendance-actions
            :id="$id"
            :jiri-id="$jiriId"
            :key="'attendance-'.$jiriId.'-'.$id.'-'.$role"
        />
    </div>
</div>
