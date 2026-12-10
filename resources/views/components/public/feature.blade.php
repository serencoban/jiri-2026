@props([
    'title',
    'description',
    'image',
    'alt',
    'reverse' => false,
])

<article class="grid items-center gap-8 lg:grid-cols-5 lg:gap-16">

    <div @class([
        'lg:col-span-2',
        'lg:order-2' => $reverse,
    ])>
        <h3 class="text-2xl font-semibold tracking-tight md:text-3xl">
            {{ $title }}
        </h3>

        <p class="mt-4 max-w-md text-base leading-7 text-text-light">
            {{ $description }}
        </p>
    </div>

    <div @class([
        'overflow-hidden rounded-2xl border border-neutral-200 bg-white p-2 sm:p-3 lg:col-span-3',
        'lg:order-1' => $reverse,
    ])>
        <img
            src="{{ asset('storage/' . $image) }}"
            alt="{{ $alt }}"
            loading="lazy"
            class="h-auto w-full rounded-xl border border-neutral-100 object-contain"
        >
    </div>

</article>
