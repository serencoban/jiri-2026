@props([
    'href',
    'contact',
    'score',
])

<a href="{{ $href }}">
    <div class="flex relative flex-col items-center border border-grey rounded-lg p-4 cursor-pointer hover:bg-light-white">
        <img class="mb-2 w-16 h-16 rounded-full object-cover" src="{{ asset('storage/cat3.jpg') }}" alt="Photo de {{ $contact->firstname }} {{ $contact->lastname }}">
        <span>{{ $contact->firstname }} {{ $contact->lastname }}</span>
        <span class="font-medium text-2xl">{{ $score }}/20</span>
    </div>
</a>
