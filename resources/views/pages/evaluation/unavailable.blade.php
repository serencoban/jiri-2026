<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $jiri->name }} - Jiri</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-white text-text-black antialiased">

<main class="flex min-h-screen items-center justify-center px-6 py-12">
    <div class="w-full max-w-xl rounded-3xl border border-neutral-200 bg-white p-8 text-center sm:p-12">
        <img src="{{ asset('storage/jiri-logo.svg') }}" alt="Logo Jiri" class="mx-auto mb-8 h-12">
        <p class="mb-6 text-sm font-medium text-text-light">{{ $jiri->name }}</p>
        @if($jiri->status === 'paused')
            <h1 class="text-2xl font-semibold sm:text-3xl">{{__('unavailable.jiri_suspended_title')}}</h1>
            <p class="mt-4 leading-relaxed text-text-light">{{__('unavailable.jiri_suspended_desc')}}</p>
            <a href="{{ request()->fullUrl() }}" class="btn-main mt-8 inline-flex justify-center" title="Vérifier si l'épreuve a repris">{{__('unavailable.try_again')}}</a>

        @elseif($jiri->status === 'finished')
            <h1 class="text-2xl font-semibold sm:text-3xl">{{__('unavailable.jiri_finished_title')}}</h1>
            <p class="mt-4 leading-relaxed text-text-light">{{__('unavailable.jiri_unstarted_desc')}}</p>

        @elseif($jiri->status === 'upcoming')
            <h1 class="text-2xl font-semibold sm:text-3xl">{{__('unavailable.jiri_unstarted_title')}}</h1>
            <p class="mt-4 leading-relaxed text-text-light">{{__('unavailable.jiri_unstarted_desc')}}</p>
            <a href="{{ request()->fullUrl() }}" class="btn-main mt-8 inline-flex justify-center" title="Vérifier si l'épreuve a commencé">{{__('unavailable.try_again')}}</a>

        @else
            <h1 class="text-2xl font-semibold sm:text-3xl">{{__('unavailable.jiri_unavailable')}}</h1>
        @endif

    </div>
</main>

</body>
</html>
