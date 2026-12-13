<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('welcome.title') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-white text-text-black antialiased">
<header class="border-b border-neutral-200">
    <nav class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-6 py-5 lg:px-12">
        <a href="/" title="{{ __('welcome.home') }}">
            <img src="{{ asset('storage/jiri-logo.svg') }}" alt="Jiri" class="h-10 transition-transform duration-300 hover:scale-105 motion-reduce:transform-none">
        </a>
        <div class="flex items-center gap-3">
            @auth
                <a href="{{ route('epreuves') }}" title="{{ __('welcome.dashboard') }}" class="btn-main transition-transform duration-200 hover:-translate-y-0.5 active:scale-95 motion-reduce:transform-none">{{ __('welcome.dashboard') }}</a>
            @else
                <a href="{{ route('login') }}" title="{{ __('welcome.login_title') }}" class="text-sm font-medium transition-colors duration-200 hover:text-main-red">{{ __('welcome.login') }}</a>
                <a href="{{ route('register') }}" title="{{ __('welcome.register_title') }}" class="btn-main hidden sm:inline-flex transition-transform duration-200 hover:-translate-y-0.5 active:scale-95 motion-reduce:transform-none">{{ __('welcome.register') }}</a>
            @endauth
        </div>
    </nav>
</header>
<main>
    <section
        x-data="{ visible: false }"
        x-intersect.once="visible = true"
        class="relative isolate overflow-hidden bg-main-red bg-center bg-[url('/storage/app/public/auth-bg.png')] bg-cover bg-no-repeat"
    >
        <div class="mx-auto flex max-w-7xl items-start flex-col justify-center px-6 py-20 text-white md:min-h-[560px] lg:px-12 lg:py-28">
            <h1 :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'" class="max-w-4xl text-4xl font-semibold leading-tight tracking-tight sm:text-5xl lg:text-6xl transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:translate-y-0 motion-reduce:opacity-100">{{ __('welcome.hero_title') }}</h1>
            <p :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'" class="mt-6 max-w-2xl text-base leading-relaxed text-white/85 md:text-lg transition-all duration-700 delay-150 ease-out motion-reduce:transition-none motion-reduce:translate-y-0 motion-reduce:opacity-100">{{ __('welcome.hero_description') }}</p>
            <div :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'" class="transition-all duration-700 delay-300 ease-out motion-reduce:transition-none motion-reduce:translate-y-0 motion-reduce:opacity-100">
                <a href="{{ route('register') }}" title="{{ __('welcome.register_title') }}" class="mt-8 inline-flex items-center justify-center rounded-lg bg-white px-6 py-3.5 text-sm font-semibold text-main-red transition-all duration-200 hover:bg-neutral-100 hover:-translate-y-0.5 hover:shadow-lg active:scale-95 motion-reduce:transform-none">{{ __('welcome.hero_button') }}</a>
            </div>
        </div>
    </section>
    <section>
        <div class="mx-auto max-w-7xl px-6 py-16 lg:px-12 lg:py-28">
            <div
                x-data="{ visible: false }"
                x-intersect.once="visible = true"
                :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                class="mx-auto mb-16 lg:mb-24 transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:translate-y-0 motion-reduce:opacity-100"
            >
                <h2 class="mt-3 text-3xl font-semibold tracking-tight md:text-4xl">{{ __('welcome.features_title') }}</h2>
                <p class="mt-4 leading-relaxed text-text-light">{{ __('welcome.features_description') }}</p>
            </div>
            <div class="space-y-16 lg:space-y-28">
                <div
                    x-data="{ visible: false }"
                    x-intersect.once="visible = true"
                    :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
                    class="transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:translate-y-0 motion-reduce:opacity-100"
                >
                    <x-public.feature
                        :title="__('welcome.organization_title')"
                        :description="__('welcome.organization_description')"
                        image="features/epreuves.png"
                        :alt="__('welcome.organization_alt')"
                    />
                </div>
                <div
                    x-data="{ visible: false }"
                    x-intersect.once="visible = true"
                    :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
                    class="transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:translate-y-0 motion-reduce:opacity-100"
                >
                    <x-public.feature
                        :title="__('welcome.evaluators_title')"
                        :description="__('welcome.evaluators_description')"
                        image="features/evaluateurs.png"
                        :alt="__('welcome.evaluators_alt')"
                        :reverse="true"
                    />
                </div>
                <div
                    x-data="{ visible: false }"
                    x-intersect.once="visible = true"
                    :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
                    class="transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:translate-y-0 motion-reduce:opacity-100"
                >
                    <x-public.feature
                        :title="__('welcome.results_title')"
                        :description="__('welcome.results_description')"
                        image="features/resultats.png"
                        :alt="__('welcome.results_alt')"
                    />
                </div>
            </div>
        </div>
    </section>
    <section class="mx-auto max-w-7xl px-6 pb-20 lg:px-12 lg:pb-28">
        <div
            x-data="{ visible: false }"
            x-intersect.once="visible = true"
            :class="visible ? 'opacity-100 scale-100' : 'opacity-0 scale-[0.98]'"
            class="rounded-3xl bg-main-red bg-[url('/storage/app/public/auth-bg.png')] bg-cover bg-center bg-no-repeat px-6 py-16 text-center text-white md:py-20 transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:scale-100 motion-reduce:opacity-100"
        >
            <h2 :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'" class="text-3xl font-semibold md:text-4xl transition-all duration-700 delay-100 ease-out motion-reduce:transition-none motion-reduce:translate-y-0 motion-reduce:opacity-100">{{ __('welcome.cta_title') }}</h2>
            <p :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'" class="mx-auto mt-4 max-w-lg text-white/80 transition-all duration-700 delay-200 ease-out motion-reduce:transition-none motion-reduce:translate-y-0 motion-reduce:opacity-100">{{ __('welcome.cta_description') }}</p>
            <div :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'" class="transition-all duration-700 delay-300 ease-out motion-reduce:transition-none motion-reduce:translate-y-0 motion-reduce:opacity-100">
                <a href="{{ route('register') }}" title="{{ __('welcome.register_title') }}" class="mt-8 inline-flex rounded-lg bg-white px-6 py-3 font-medium text-main-red transition-all duration-200 hover:bg-neutral-100 hover:-translate-y-0.5 hover:shadow-lg active:scale-95 motion-reduce:transform-none">{{ __('welcome.cta_button') }}</a>
            </div>
        </div>
    </section>
</main>
<footer class="border-t border-neutral-200">
    <div
        x-data="{ visible: false }"
        x-intersect.once="visible = true"
        :class="visible ? 'opacity-100' : 'opacity-0'"
        class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-5 px-6 py-8 md:flex-row lg:px-12 transition-opacity duration-500 motion-reduce:transition-none motion-reduce:opacity-100"
    >
        <img src="{{ asset('storage/jiri-logo.svg') }}" alt="Jiri" class="h-8">
        <p class="text-sm text-text-light">© {{ date('Y') }} Jiri - {{ __('welcome.copyright') }}</p>
    </div>
</footer>
@livewireScripts
</body>
</html>
