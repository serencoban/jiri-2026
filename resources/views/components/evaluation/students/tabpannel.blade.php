@props([
    'assignment',
    'links' => [],
])

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3 lg:gap-8">
    <div class="min-w-0 lg:col-span-2">
        <h3 class="text-2xl font-semibold md:text-3xl">{{ $assignment->project->name }}</h3>
        <p class="mt-3 text-sm leading-7 text-text-light md:text-base">{{ $assignment->project->description }}</p>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
            @if ($assignment->project->brief_url)
                <a href="{{ $assignment->project->brief_url }}" target="_blank" rel="noopener noreferrer" class="btn-sec text-center" title="{{ __('actions.view_brief') }}">{{ __('actions.brief') }}</a>
            @endif
            @foreach ($links as $link)
                <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer" class="btn-sec text-center" title="{{ __('actions.view_link', ['label' => $link['label']]) }}">{{ $link['label'] }}</a>
            @endforeach
        </div>
        <div class="mt-8">
            <label for="comment-{{ $assignment->id }}" class="mb-3 block text-base font-semibold">{{ __('title.project_comment') }}</label>
            <textarea wire:model="comments.{{ $assignment->id }}" id="comment-{{ $assignment->id }}" rows="3" class="block w-full resize-y rounded-xl border border-neutral-200 bg-light-white p-4 text-sm outline-none transition focus:border-main-red" placeholder="{{ __('text.comment_placeholder') }}"></textarea>
        </div>
        @error('comments.' . $assignment->id)
        <p class="mt-2 text-sm text-main-red">
            {{ $message }}
        </p>
        @enderror
    </div>

    <aside class="flex flex-col justify-between gap-5 self-stretch rounded-2xl border border-neutral-200 bg-white p-5 lg:p-6">
        <div>
            <h4 class="text-2xl font-semibold">{{ __('title.project_evaluation') }}</h4>
            <p class="mt-1 text-sm leading-6 text-text-light">{{ __('text.project_evaluation_desc') }}</p>
        </div>
        <div class="pt-5">
            <label for="score-{{ $assignment->id }}" class="mb-2 block text-sm font-medium text-text-light">{{ __('title.project_score') }}</label>
            <div class="flex items-center gap-2">
                <input type="number" wire:model="scores.{{ $assignment->id }}" id="score-{{ $assignment->id }}" min="0" max="20" step="0.01" placeholder="0" class="h-12 w-28 rounded-xl border border-neutral-200 px-4 text-2xl font-semibold text-main-red outline-none transition focus:border-main-red">
                <span class="text-xl font-medium text-text-light">/20</span>
            </div>
            @error('scores.' . $assignment->id)
            <p class="mt-2 text-sm text-main-red">
                {{ $message }}
            </p>
            @enderror
        </div>
    </aside>
</div>
