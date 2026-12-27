@props([
    'code',
    'title',
    'description',
])
    <!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $code }} {{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col text-neutral-900 ">
<header class="px-8 py-6">
    <a href="{{ url('/') }}">
        <img class="mx-auto mb-8 h-auto w-24 sm:w-32" src="{{ asset('storage/jiri-logo.svg') }}" alt="{{ __('text.logo') }}">
    </a>
</header>
<main class="flex flex-1 flex-col items-center justify-center px-6 py-16 text-center">
    <span class="text-[110px] md:text-[160px] font-bold leading-none tracking-tighter text-[#cf4345]">{{ $code }}</span>
    <h1 class="mt-6 text-3xl md:text-4xl font-semibold tracking-tight">{{ $title }}</h1>
    <p class="mt-4 max-w-md text-neutral-500 leading-relaxed">{{ $description }}</p>
    <a href="{{ url('/') }}" class="mt-8 inline-flex items-center gap-3 bg-[#cf4345] px-6 py-3 rounded-sm text-sm font-medium text-white transition-colors hover:bg-[#b6383a]">
        <span aria-hidden="true">&larr;</span>
        {{ __('errors.back_home') }}
    </a>

</main>
<footer class="py-6 text-center text-xs text-neutral-400">Jiri. &copy; {{ date('Y') }}</footer>
</body>
</html>
