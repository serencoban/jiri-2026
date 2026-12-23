<?php

use App\Models\Assignment;
use App\Models\Contact;
use App\Models\Implementation;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component {

    public bool $open = false;
    public string $jiriId;
    public Contact $student;
    public array $selectedAssignments = [];

    public function mount(): void
    {
        $this->student = new Contact();
    }

    #[On('open-edit-student-assignments')]
    public function open(string $studentId): void
    {
        $jiri = auth()->user()->jiris()->findOrFail($this->jiriId);
        $this->student = $jiri->evaluated()->findOrFail($studentId);
        $this->selectedAssignments = [];

        $excludedAssignments = Implementation::query()
            ->where('contact_id', $this->student->id)
            ->where('is_excluded', true)
            ->pluck('assignment_id');

        foreach ($this->assignments as $assignment) {
            if (!$excludedAssignments->contains($assignment->id)) {
                $this->selectedAssignments[] = $assignment->id;
            }
        }
        $this->resetValidation();
        $this->open = true;
    }

    public function close(): void
    {
        $this->open = false;
    }

    #[Computed]
    public function assignments()
    {
        $jiri = auth()->user()->jiris()->findOrFail($this->jiriId);

        return Assignment::query()
            ->where('jiri_id', $jiri->id)
            ->with('project')
            ->get();
    }

    public function submit(): void
    {
        $this->validate(['selectedAssignments' => ['array'], 'selectedAssignments.*' => ['integer']]);
        $jiri = auth()->user()->jiris()->findOrFail($this->jiriId);
        $student = $jiri->evaluated()->findOrFail($this->student->id);

        foreach ($this->assignments as $assignment) {
            $implementation = Implementation::firstOrCreate(
                [
                    'contact_id' => $student->id,
                    'assignment_id' => $assignment->id,
                ],
                [
                    'links' => [],
                ]
            );

            $implementation->update([
                'is_excluded' => !in_array(
                    $assignment->id,
                    $this->selectedAssignments
                ),
            ]);
        }
        $this->close();
        $this->dispatch('student-assignments-updated');
    }
};

?>

<x-modals.base open="$wire.open">
    <form wire:submit="submit">

        <div class="mb-6 flex items-center justify-between gap-4">
            <h2 class="text-2xl font-semibold">
                Gérer les devoirs de {{ $student->firstname }}
                {{ $student->lastname }}
            </h2>

            <button type="button"
                    wire:click="close"
                    class="flex h-9 w-9 items-center justify-center rounded-lg hover:bg-neutral-100">
                ✕
            </button>
        </div>

        <div class="max-h-[50vh] space-y-3 overflow-y-auto">

            @forelse ($this->assignments as $assignment)

                <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-neutral-200 p-4">

                    <input
                        type="checkbox"
                        wire:model="selectedAssignments"
                        value="{{ $assignment->id }}"
                    >

                    <div class="min-w-0 flex-1">
                        <span class="block font-medium">
                            {{ $assignment->project->name }}
                        </span>

                        <span class="text-sm text-text-light">
                            Pondération : {{ $assignment->weight }} %
                        </span>
                    </div>

                </label>

            @empty

                <p class="text-sm text-text-light">
                    Aucun devoir associé.
                </p>

            @endforelse

        </div>

        <button type="submit" class="btn-main mt-6 w-full">
            {{ __('actions.save') }}
        </button>

    </form>
</x-modals.base>
