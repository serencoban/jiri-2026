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
    public function evaluators()
    {
        return $this->jiri->evaluators()->orderBy('lastname')->get();
    }
};
?>

<div class="mt-6">
    <h2 class="text-2xl font-semibold">{{ __('title.evaluators') }}</h2>
    <p class="mt-2 text-sm text-text-light">{{ __('text.select_evaluator') }}</p>

    <ul class="mt-6 divide-y divide-neutral-200">
        @forelse ($this->evaluators as $evaluator)
            <li>
                <a href="{{ route('evaluators.index', ['jiri' => $this->jiri, 'evaluator' => $evaluator]) }}" class="flex items-center justify-between gap-4 rounded-lg px-3 py-4 transition hover:bg-light-white hover:text-main-red" title="{{ __('text.view_evaluator_evaluations', ['name' => $evaluator->firstname . ' ' . $evaluator->lastname]) }}">
                    <div class="flex min-w-0 items-center gap-3">
                        <img src="{{ asset('storage/cat3.jpg') }}" alt="" class="h-10 w-10 shrink-0 rounded-full object-cover">
                        <span class="font-medium">{{ $evaluator->firstname }} {{ $evaluator->lastname }}</span>
                    </div>
                    <span aria-hidden="true">→</span>
                </a>
            </li>
        @empty
            <li class="py-6 text-center text-sm text-text-light">{{ __('unavailable.evaluator_notfound') }}</li>
        @endforelse
    </ul>
</div>
