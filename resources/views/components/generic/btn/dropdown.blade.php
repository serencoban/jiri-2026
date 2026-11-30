@props([
    'label',
    'items' => [],
])

<div
    x-data="{
        isOpen: false,
        openedWithKeyboard: false,
        selected: '{{ $label }}',

        getLabel() {
            const labels = {
                ongoing: 'En cours',
                upcoming: 'À venir',
                finished: 'Terminée',
            };

            return labels[this.selected] ?? this.selected;
        },

        getClasses() {
            const classes = {
                ongoing: 'border-green-500 text-green-600 bg-green-50',
                upcoming: 'border-main-red text-main-red ',
                finished: 'border-neutral-300 text-neutral-600 bg-neutral-50',
            };

            return classes[this.selected] ?? 'border-neutral-300 text-neutral-500 bg-white';
        },

        select(value) {
            this.selected = value;
            this.isOpen = false;
            this.openedWithKeyboard = false;
        }
    }"
    class="relative inline-block w-40"
    @click.stop
    x-on:keydown.esc.window="isOpen = false; openedWithKeyboard = false"
>

    <button
        type="button"
        class="inline-flex w-full items-center justify-center gap-2 whitespace-nowrap rounded-lg border px-4 py-2 text-sm font-medium transition"
        :class="getClasses()"
        aria-haspopup="true"
        x-on:click="isOpen = !isOpen"
        x-bind:aria-expanded="isOpen || openedWithKeyboard"
    >
        <span x-text="getLabel()"></span>
        <x-svg.arrow />
    </button>

    <div
        x-cloak
        x-show="isOpen || openedWithKeyboard"
        x-transition
        x-on:click.outside="isOpen = false; openedWithKeyboard = false"
        class="absolute left-0 top-11 z-20 flex min-w-48 flex-col overflow-hidden rounded-lg border border-neutral-200 bg-white shadow-lg"
        role="menu"
    >
        @foreach ($items as $item)
            <button
                type="button"
                @click="select('{{ $item['value'] }}')"
                class="flex w-full items-center justify-between px-5 py-3 text-left text-sm transition hover:bg-neutral-50"
                :class="selected === '{{ $item['value'] }}' ? 'font-semibold bg-neutral-50' : ''"
                role="menuitem"
            >
                <span>{{ $item['label'] }}</span>

                <span
                    class="h-2.5 w-2.5 rounded-full"
                    @class([
                        'bg-green-500' => $item['value'] === 'ongoing',
                        'bg-amber-500' => $item['value'] === 'upcoming',
                        'bg-neutral-400' => $item['value'] === 'finished',
                    ])
                ></span>
            </button>
        @endforeach
    </div>
</div>
