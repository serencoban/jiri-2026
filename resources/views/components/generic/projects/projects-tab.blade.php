@props([
    'tabs',
    'showImpressions' => false,
])

<div class="flex overflow-x-auto border-b border-neutral-200" role="tablist">
    @foreach ($tabs as $id => $title)
        <button type="button" role="tab" @click="selectedTab = '{{ $id }}'" :aria-selected="selectedTab === '{{ $id }}'" :class="selectedTab === '{{ $id }}' ? 'border-main-red text-main-red bg-red-50' : 'border-transparent text-text-light hover:text-neutral-900'" class="shrink-0 border-b-2 px-4 py-3 text-sm font-medium transition" title="Consulter {{ $title }}">
            {{ $title }}
        </button>
    @endforeach

    @if ($showImpressions)
        <button type="button" role="tab" @click="selectedTab = 'impressions'" :aria-selected="selectedTab === 'impressions'" :class="selectedTab === 'impressions' ? 'border-main-red text-main-red bg-red-50' : 'border-transparent text-text-light hover:text-neutral-900'" class="shrink-0 border-b-2 px-4 py-3 text-sm font-medium transition" title="Consulter les impressions générales">
            Impressions générales
        </button>
    @endif
</div>
