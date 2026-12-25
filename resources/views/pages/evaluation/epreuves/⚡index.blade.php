<?php

use App\Enums\EnumsAttendanceRole;
use App\Models\Attendance;
use App\Models\Contact;
use App\Models\Evaluation;
use App\Models\Jiri;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::evaluators', ['title' => 'Evaluation Jiri 2027'])]
class extends Component {

    public Jiri $jiri;
    public Contact $evaluator;
    public string $token;
    public string $studentSearch = '';
    public string $assignmentSearch = '';

    public function mount(): void
    {
        $this->token = request()->query('token');

        $attendance = Attendance::query()
            ->where('token', $this->token)
            ->where('role', EnumsAttendanceRole::Evaluator->value)
            ->firstOrFail();

        $this->jiri = $attendance->jiri;
        $this->evaluator = $attendance->contact;
    }

    #[Computed]
    public function evaluated()
    {
        return $this->jiri
            ->evaluated()
            ->when($this->studentSearch, function ($query) {
                $query->where(function ($query) {
                    $query
                        ->where('firstname', 'like', '%' . $this->studentSearch . '%')
                        ->orWhere('lastname', 'like', '%' . $this->studentSearch . '%')
                        ->orWhere('email', 'like', '%' . $this->studentSearch . '%');
                });
            })
            ->get();
    }

    #[Computed]
    public function projects()
    {
        return $this->jiri
            ->projects()
            ->when($this->assignmentSearch, function ($query) {
                $query->where(function ($query) {
                    $query
                        ->where('name', 'like', '%' . $this->assignmentSearch . '%')
                        ->orWhere('description', 'like', '%' . $this->assignmentSearch . '%');
                });
            })
            ->get();
    }

    #[Computed]
    public function evaluations()
    {
        return Evaluation::query()
            ->where('jiri_id', $this->jiri->id)
            ->where('evaluator_id', $this->evaluator->id)
            ->get()
            ->keyBy('student_id');
    }

    public function evaluationStatus(string $studentId): string
    {
        $evaluation = $this->evaluations->get($studentId);

        if (!$evaluation) {
            return 'pending';
        }

        return $evaluation->submitted_at ? 'submitted' : 'draft';
    }
};

?>
<div>
    <div class="flex flex-col gap-6 pb-12 md:flex-row md:items-center md:justify-between md:pb-16 lg:pb-20">
        <h1 class="text-3xl font-semibold md:text-4xl">{{ $jiri->name }}</h1>
        <div class="flex flex-col gap-1 md:text-right">
            <span class="text-sm text-text-light">{{ __('title.evaluator') }}</span>
            <p class="text-lg font-semibold">{{ $evaluator->firstname }} {{ $evaluator->lastname }}</p>
        </div>
    </div>

    <section class="pb-14 md:pb-16 lg:pb-20">
        <div class="flex flex-col gap-4 mb-6 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold md:text-3xl">{{ __('title.students_list') }}</h2>
                <p class="mt-1 text-sm text-text-light">{{ $this->evaluated->count() }} @choice('text.student_count', $this->evaluated)</p>
            </div>

            <div class="flex items-center gap-3 md:w-auto">
                <div class="min-w-0 flex-1 md:w-80 md:flex-none">
                    <x-generic.table.table-filter.search-input
                        id="student-search"
                        :placeholder="__('text.search_student')"
                        wire:model.live.debounce.300ms="studentSearch"
                    />
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 xl:gap-6">
            @forelse ($this->evaluated as $student)
                <x-evaluation.students.card
                    :id="$student->id"
                    :image="$student->image"
                    :contact="$student->firstname . ' ' . $student->lastname"
                    :href="route('evaluation.evaluated.show', ['student' => $student, 'token' => $token,])"
                    :status="$this->evaluationStatus($student->id)"
                />
            @empty
                <div class="col-span-full rounded-2xl border border-neutral-200 p-6 text-center text-text-light">
                    {{ __('unavailable.student_notfound') }}
                </div>
            @endforelse
        </div>
    </section>
    <section class="pb-14 md:pb-16 lg:pb-20">
        <div class="flex flex-col gap-4 mb-6 md:flex-row md:items-center md:justify-between">
            <div>
                <div class="flex items-center gap-3">
                    <h2 class="text-2xl font-semibold md:text-3xl">{{ __('title.assignment_list') }}</h2>
                </div>
                <p class="mt-1 text-sm text-text-light">{{ $this->projects->count() }} @choice('text.assignment_count', $this->projects)</p>
            </div>

            <div class="flex items-center gap-3 md:w-auto">
                <div class="min-w-0 flex-1 md:w-80 md:flex-none">
                    <x-generic.table.table-filter.search-input
                        id="assignment-search"
                        :placeholder="__('text.search_assignment')"
                        wire:model.live.debounce.300ms="assignmentSearch"
                    />
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3 xl:gap-6">
            @forelse ($this->projects as $project)
                <x-generic.projects.card-project
                    :project="$project"
                    :weighting="$project->pivot->weight"
                />
            @empty
                <div class="col-span-full rounded-2xl border border-neutral-200 p-6 text-center text-text-light">
                    {{ __('unavailable.assignment_notfound') }}
                </div>
            @endforelse
        </div>
    </section>
</div>
