@props([
    'status' => 'upcoming',
])

@props([
    'status' => 'upcoming',
])

<div class="flex items-center">
    <span class="h-2.5 w-2.5 rounded-full {{ match($status) {
        'upcoming' => 'bg-main-red',
        'ongoing' => 'bg-green-500',
        'paused' => 'bg-amber-500',
        'finished' => 'bg-neutral-500',
        default => 'bg-neutral-300',
    } }}"></span>

    <span class="px-4 py-3">{{ match($status) {
        'upcoming' => 'À venir',
        'ongoing' => 'En cours',
        'paused' => 'En pause',
        'finished' => 'Terminé',
        default => 'Inconnu',
    } }}</span>
</div>
