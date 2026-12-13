<div
    x-data="{
        visible: false,
        message: '',
        type: 'success',
        timer: null
    }"
    @toast.window="
        message = $event.detail.message;
        type = $event.detail.type;
        visible = true;
        clearTimeout(timer);
        timer = setTimeout(() => visible = false, 4000);
    "
    x-cloak
    x-show="visible"
    x-transition
    role="status"
    class="fixed bottom-4 right-4 left-4 z-[100] flex items-center gap-3
           rounded-xl border bg-white p-4 shadow-lg
           sm:left-auto sm:max-w-md"
    :class="type === 'success'
        ? 'border-green-200'
        : 'border-red-200'"
>
    <span
        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full font-semibold"
        :class="type === 'success'
            ? 'bg-green-50 text-green-600'
            : 'bg-red-50 text-main-red'"
        x-text="type === 'success' ? '✓' : '!'"
        aria-hidden="true"
    ></span>

    <p
        class="flex-1 text-sm font-medium"
        x-text="message"
    ></p>

    <button
        type="button"
        @click="visible = false"
        title="Fermer la notification"
        aria-label="Fermer la notification"
        class="shrink-0 rounded-lg p-2 text-neutral-500 hover:bg-neutral-100"
    >
        ✕
    </button>
</div>
