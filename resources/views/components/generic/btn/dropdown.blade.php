@props([
    'label',
    'items' => [],
])

<div x-data="{ open: false }" class="relative inline-block w-40" @click.stop @keydown.escape.window="open = false">

    <button type="button" @click="open = !open" :aria-expanded="open" class="inline-flex w-full items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm font-medium transition">
        <span>{{ $label }}</span>
        <x-svg.arrow />
    </button>

    <div x-cloak x-show="open" x-transition @click.outside="open = false" class="absolute left-0 top-11 z-50 flex min-w-48 flex-col overflow-hidden rounded-lg border border-neutral-200 bg-white shadow-lg">

        @foreach ($items as $item)
            <a href="{{ $item['href'] ?? '#' }}" @click="open = false" class="block w-full px-5 py-3 text-left text-sm transition hover:bg-neutral-50">
                {{ $item['label'] }}
            </a>
        @endforeach

    </div>

</div>
