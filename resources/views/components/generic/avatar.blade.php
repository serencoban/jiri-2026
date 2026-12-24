@props([
    'image' => null,
    'size' => 'medium',
])

<img
    src="{{ $image ? asset('storage/avatars/' . $size . '/' . pathinfo($image, PATHINFO_FILENAME) . '.webp') : asset('storage/cat1.jpg') }}"
    alt="Photo de profil"
    {{ $attributes->merge(['class' => 'rounded-full object-cover']) }}
>
