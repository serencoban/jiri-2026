@props([
    'title',
    'jiri',
    'evaluator',
    'students',
    'scores',
])

<div>
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <h2 class="text-xl font-semibold md:text-2xl">{{ $title }}</h2>
    </div>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5">

        @forelse ($students as $student)
            <x-admin.students.evaluated-card
                :contact="$student"
                :score="$scores->get($student->id)"
                :href="route('evaluators.show', [
                    'jiri' => $jiri,
                    'student' => $student,
                    'evaluator' => $evaluator,
                ])"
            />
        @empty
            <p class="text-sm text-text-light">{{__('unavailable.student_notfound')}}</p>
        @endforelse
    </div>
</div>
