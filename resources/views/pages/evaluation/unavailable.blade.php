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
            <h1 class="text-2xl font-semibold sm:text-3xl">L'épreuve est en pause</h1>
            <p class="mt-4 leading-relaxed text-text-light">Les évaluations sont temporairement suspendues. Vous pourrez reprendre votre travail dès que l'organisateur aura relancé l'épreuve.</p>
            <a href="{{ request()->fullUrl() }}" class="btn-main mt-8 inline-flex justify-center" title="Vérifier si l'épreuve a repris">Réessayer</a>

        @elseif($jiri->status === 'finished')
            <h1 class="text-2xl font-semibold sm:text-3xl">L'épreuve est terminée</h1>
            <p class="mt-4 leading-relaxed text-text-light">Les évaluations sont désormais clôturées. Merci pour votre participation et pour le temps consacré aux étudiants.</p>

        @elseif($jiri->status === 'upcoming')
            <h1 class="text-2xl font-semibold sm:text-3xl">L'épreuve n'a pas encore commencé</h1>
            <p class="mt-4 leading-relaxed text-text-light">Vous pourrez accéder aux évaluations dès que l'organisateur aura lancé l'épreuve.</p>
            <a href="{{ request()->fullUrl() }}" class="btn-main mt-8 inline-flex justify-center" title="Vérifier si l'épreuve a commencé">Réessayer</a>

        @else
            <h1 class="text-2xl font-semibold sm:text-3xl">L'épreuve est indisponible</h1>
        @endif

    </div>
</main>

</body>
</html>
