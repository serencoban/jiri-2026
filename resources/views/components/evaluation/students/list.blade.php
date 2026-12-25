<?php

use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    public string $id;

    #[Computed]
    public function jiri()
    {
        return auth()->user()->jiris()->findOrFail($this->id);
    }

    #[Computed]
    public function students()
    {
        return $this->jiri->evaluated()->orderBy('lastname')->get();
    }
};
?>

<div class="mt-6">
    <h2 class="text-2xl font-semibold">{{ __('title.evaluated') }}</h2>
    <p class="mt-2 text-sm text-text-light">{{ __('text.select_student') }}</p>

    <ul class="mt-6 divide-y divide-neutral-200">
        @forelse ($this->students as $student)
            <li>
                <a href="{{ route('students.index', ['jiri' => $this->jiri, 'student' => $student]) }}" class="flex items-center justify-between gap-4 rounded-lg px-3 py-4 transition hover:bg-light-white hover:text-main-red" title="{{ __('text.view_student_results', ['name' => $student->firstname . ' ' . $student->lastname]) }}">
                    <div class="flex min-w-0 items-center gap-3">
                        <img src="{{ asset('storage/cat3.jpg') }}" alt="" class="h-10 w-10 shrink-0 rounded-full object-cover">
                        <span class="font-medium">{{ $student->firstname }} {{ $student->lastname }}</span>
                    </div>
                    <span aria-hidden="true">→</span>
                </a>
            </li>
        @empty
            <li class="py-6 text-center text-sm text-text-light">{{ __('unavailable.student_notfound') }}</li>
        @endforelse
    </ul>
</div>
