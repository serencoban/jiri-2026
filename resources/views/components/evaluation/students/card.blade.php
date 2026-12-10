@props([
    'id',
    'image',
    'contact',
    'href',
    'status' => 'pending',
])

<div class="relative h-full">
    <a href="{{ $href }}" class="block h-full">
        <div class="flex h-full flex-col rounded-2xl border border-neutral-200 bg-white p-4 transition hover:border-neutral-300 hover:bg-light-white sm:p-5">
            <div class="flex justify-end">
                <span @class([
                    'inline-flex items-center gap-1.5 rounded-md border px-2.5 py-1 text-xs font-medium',
                    'border-neutral-200 bg-neutral-50 text-neutral-500' => $status === 'pending',
                    'border-amber-200 bg-amber-50 text-amber-600' => $status === 'draft',
                    'border-green-200 bg-green-50 text-green-600' => $status === 'submitted',
                ])>
                    <span class="h-2 w-2 rounded-full bg-current"></span>

                    {{ match($status) {
                        'pending' => 'À évaluer',
                        'draft' => 'Brouillon',
                        'submitted' => 'Envoyée',
                        default => 'À évaluer',
                    } }}
                </span>
            </div>

            <div class="flex flex-1 flex-col items-center justify-center py-4 text-center">
                <img class="mb-3 h-16 w-16 rounded-full object-cover" src="{{ $image }}" alt="Photo de {{ $contact }}">
                <span class="max-w-full text-lg font-semibold">{{ $contact }}</span>
            </div>
        </div>
    </a>
</div>
