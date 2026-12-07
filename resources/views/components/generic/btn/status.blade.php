@props([
    'status'=>'upcoming'
])
<div>
    @if($status === 'upcoming')
        <div class=" flex flex-row-reverse items-center">
            <span class=" px-4 py-3 ">A venir</span><span class="h-2.5 w-2.5 rounded-full bg-green-500"></span>
        </div>
    @elseif($status === 'ongoing')
        <div class=" flex flex-row-reverse items-center">
            <span class=" px-4 py-3 ">En cours</span><span class="h-2.5 w-2.5 rounded-full bg-main-red"></span>
        </div>
    @elseif($status === 'finished')
        <div class=" flex flex-row-reverse items-center">
            <span class=" px-4 py-3 ">Terminé</span><span class="h-2.5 w-2.5 rounded-full bg-neutral-500"></span>
        </div>
    @endif
</div>
