@props([
    'status' => 'upcoming',
])

@php
    $label = match($status) {
        'upcoming' => 'À venir',
        'ongoing' => 'En cours',
        'paused' => 'En pause',
        'finished' => 'Terminé',
        default => 'Inconnu',
    };

    $color = match($status) {
        'upcoming' => 'bg-main-red',
        'ongoing' => 'bg-green-500',
        'paused' => 'bg-amber-500',
        'finished' => 'bg-neutral-500',
        default => 'bg-neutral-300',
    };
@endphp

<div class="flex items-center">
    <span class="h-2.5 w-2.5 rounded-full {{ $color }}"></span>
    <span class="px-4 py-3">{{ $label }}</span>
</div>
