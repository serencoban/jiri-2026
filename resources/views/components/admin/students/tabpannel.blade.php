@props([
    'title',
    'jiri',
    'student',
    'evaluators',
    'scores',
])

<div>
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <h2 class="text-xl font-semibold md:text-2xl">{{ $title }}</h2>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5">

        @forelse ($evaluators as $evaluator)
            <x-admin.students.evaluated-card
                :contact="$evaluator"
                :score="$scores->get($evaluator->id)"
                :is-owner="$evaluator->id === auth()->user()->contact_id"
                :href="route('students.show', [
                    'jiri' => $jiri,
                    'student' => $student,
                    'evaluator' => $evaluator,
                ])"
            />
        @empty
            <div class="col-span-full rounded-xl border border-neutral-200 p-6 text-center">
                <p class="text-sm text-text-light">
                    Aucun évaluateur à afficher.
                </p>
            </div>
        @endforelse

    </div>
</div>
