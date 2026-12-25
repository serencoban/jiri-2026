<?php

use App\Models\Contact;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use App\Models\Implementation;
use App\Models\Assignment;

new class extends Component {

    public bool $open = false;
    public string $jiriId;
    public Contact $student;
    public array $links = []; // déclaration et initialisation de la propriété

    public function mount(): void
    {
        $this->student = new Contact(); // initialise un objet Contact vide
    }

    #[On('open-edit-implementation')]
    public function open(string $studentId): void
    {
        $jiri = auth()->user()->jiris()->findOrFail($this->jiriId);
        $this->student = $jiri->evaluated()->findOrFail($studentId);
        $this->links = [];

        $implementations = $this->student->implementations()
            ->whereIn('assignment_id', $this->assignments->pluck('id'))
            ->get()
            ->keyBy('assignment_id');

        foreach ($this->assignments as $assignment) {
            $this->links[$assignment->id] =
                $implementations->get($assignment->id)?->links ?? [];
        }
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
            ->whereDoesntHave('implementations', function ($query) {
                $query->where('contact_id', $this->student->id)
                    ->where('is_excluded', true);
            })
            ->with('project')
            ->get();
    }

    public function addLink(int $assignmentId): void
    {
        $this->links[$assignmentId][] = [
            'label' => '',
            'url' => '',
        ];
    }

    public function removeLink(int $assignmentId, int $index): void
    {
        unset($this->links[$assignmentId][$index]);
    }

    public function submit(): void
    {
        $jiri = auth()->user()->jiris()->findOrFail($this->jiriId);
        $student = $jiri->evaluated()->findOrFail($this->student->id);

        $this->validate([
            'links.*' => ['array'],
            'links.*.*' => ['array:label,url'],
            'links.*.*.label' => ['required', 'string'],
            'links.*.*.url' => ['required', 'url:http,https'],
        ]);

        foreach ($this->assignments as $assignment) {
            $links = array_values($this->links[$assignment->id]); // réindexe le tableau des liens

            $conditions = [
                'contact_id' => $student->id,
                'assignment_id' => $assignment->id,
            ]; // permet de retrouver l'implémentation de l'étudiant pour ce devoir

            Implementation::updateOrCreate(
                $conditions,
                ['links' => $links]
            ); // crée l'implémentation si elle n'existe pas, sinon met à jour ses liens
        }

        $this->close();
    }
};

?>

<x-modals.base open="$wire.open">
    <form wire:submit="submit">

        <div class="mb-6 flex items-center justify-between gap-4">
            <h2 class="text-2xl font-semibold">{{ __('title.manage_student_links', ['name' => $student->firstname . ' ' . $student->lastname]) }}</h2>
            <button type="button" wire:click="close" class="flex h-9 w-9 items-center justify-center rounded-lg hover:bg-neutral-100" title="{{ __('actions.close_modal') }}" aria-label="{{ __('actions.close_modal') }}">✕</button>
        </div>

        <div class="max-h-[60vh] space-y-4 overflow-y-auto">
            @forelse ($this->assignments as $assignment)
                <section class="rounded-xl border border-neutral-200 p-4">
                    <h3 class="mb-4 text-lg font-semibold">{{ $assignment->project->name }}</h3>
                    @foreach ($links[$assignment->id] ?? [] as $index => $link)
                        <div class="mb-3 flex flex-wrap items-center gap-2">
                            <input type="text" wire:model="links.{{ $assignment->id }}.{{ $index }}.label" placeholder="{{ __('text.label') }}" aria-label="{{ __('text.link_label') }}" class="min-w-24 flex-1 rounded-lg border border-neutral-200 p-3 text-sm">
                            <input type="url" wire:model="links.{{ $assignment->id }}.{{ $index }}.url" placeholder="https://..." aria-label="{{ __('text.link_url') }}" class="min-w-40 flex-[2] rounded-lg border border-neutral-200 p-3 text-sm">
                            <button type="button" wire:click="removeLink({{ $assignment->id }}, {{ $index }})" class="p-3 text-main-red" title="{{ __('actions.remove_link') }}" aria-label="{{ __('actions.remove_link') }}">✕</button>
                        </div>
                    @endforeach
                    <button type="button" wire:click="addLink({{ $assignment->id }})" class="text-sm font-medium text-main-red hover:underline" title="{{ __('actions.add_link') }}">+ {{ __('actions.add_link') }}</button>
                </section>
            @empty
                <p class="text-sm text-text-light">{{ __('unavailable.assignment_notfound') }}</p>
            @endforelse
        </div>

        @if ($errors->any())
            <p class="mt-4 text-sm text-main-red">{{ __('validation.invalid_links') }}</p>
        @endif
        <button type="submit" class="btn-main mt-6 w-full" title="{{ __('actions.save_links') }}" wire:loading.attr="disabled">{{ __('actions.save') }}</button>
    </form>
</x-modals.base>
