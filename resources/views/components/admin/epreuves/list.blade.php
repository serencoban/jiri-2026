@props([
    'jiris'
])

<div class="md:table-row-group">
    @forelse ($jiris as $jiri)
        <x-generic.table.epreuve-row :jiri="$jiri" />
    @empty
        <div class="p-8 text-center border border-neutral-200 rounded-2xl md:table-row">
            <p class="text-text-light">{{__('unavailable.jiri_notfound')}}</p>
        </div>
    @endforelse
</div>
