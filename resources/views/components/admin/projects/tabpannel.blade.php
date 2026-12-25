@props([
    'assignment',
    'links' => [],
    'evaluator',
    'score',
])

<div class="grid grid-cols-1 items-stretch gap-6 lg:grid-cols-3 lg:gap-8">
    <div class="min-w-0 lg:col-span-2">
        <h3 class="text-2xl font-semibold md:text-3xl">{{ $assignment->project->name }}</h3>
        <p class="mt-2 text-sm leading-6 text-text-light md:text-base">{{ $assignment->project->description }}</p>
        <div class="mt-6 flex flex-wrap gap-3">
            @if ($assignment->project->brief_url)
                <a href="{{ $assignment->project->brief_url }}" target="_blank" rel="noopener noreferrer" class="btn-sec" title="Consulter le cahier des charges">{{__('text.project_brief')}}</a>
            @endif
            @foreach ($links as $link)
                <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer" class="btn-sec" title="Consulter {{ $link['label'] }}">{{ $link['label'] }}</a>
            @endforeach

        </div>
        <div class="mt-8">
            <h4 class="mb-3 text-lg font-medium">{{__('text.comment')}}</h4>
            <p class="w-full rounded-xl border border-neutral-200 bg-light-white p-4 text-text-light">{{ $score->comment ?? __('unavailable.com_notfound') }}</p>
        </div>
    </div>

    <aside class="flex h-full flex-col justify-between gap-6 rounded-2xl border border-neutral-200 bg-white p-5 lg:p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <span class="block text-sm text-text-light">{{__('title.evaluator')}}</span>
                <span class="mt-1 block text-lg font-semibold">{{ $evaluator->firstname }} {{ $evaluator->lastname }}</span>
            </div>
            <button type="button" @click="$dispatch('open-drawer', { form: 'evaluation.evaluators.list', id: '{{ $assignment->jiri_id }}' })" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg transition hover:bg-neutral-100" title="Changer d'évaluateur" aria-label="Changer d'évaluateur">
                <x-svg.up-down-arrow/>
            </button>
        </div>
        <div class=" pt-5">
            <span class="block text-sm text-text-light">{{__('text.project_note')}}</span>
            <span class="mt-2 block text-3xl font-semibold text-main-red">{{ $score->score ?? '-' }}/20</span>
        </div>
    </aside>
</div>
