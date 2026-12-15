<?php

use App\Models\Contact;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use App\Models\Implementation;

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
        $jiri = auth()->user()->jiris()->findOrFail($this->jiriId); // le jiri en question

        $this->student = $jiri->evaluated()->findOrFail($studentId); // l'élève en question qui appartient au jiri

        $this->links = []; // réinitialise les liens pour ne pas conserver ceux de l'étudiant précédent

        foreach ($this->assignments as $assignment) { // pour chaque devoir
            $links = DB::table('implementations') // préparation d'une requête SQL sur la table des implementations
            ->where('contact_id', $this->student->id) // on cherche l'étudiant sélectionné
            ->where('assignment_id', $assignment->id) // le devoir qui vient de la boucle
            ->value('links'); // exécute la requête et récupère directement la valeur de la colonne links

            $this->links[$assignment->id] = [];

            if ($links) {
                $this->links[$assignment->id] = json_decode($links, true);
            }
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

        return DB::table('assignments')
            ->join('projects', 'projects.id', '=', 'assignments.project_id') // on a besoin d'une jointure car le nom du projet ne se trouve pas dans assignment
            ->where('assignments.jiri_id', $jiri->id) // le jiri en question
            ->select('assignments.id', 'projects.name')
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
            <h2 class="text-2xl font-semibold">Gérer les liens de {{ $student->firstname }} {{ $student->lastname }}</h2>
            <button type="button" wire:click="close" class="flex h-9 w-9 items-center justify-center rounded-lg hover:bg-neutral-100" title="Fermer la modal" aria-label="Fermer la modal">✕</button>
        </div>

        <div class="max-h-[60vh] space-y-4 overflow-y-auto">
            @forelse ($this->assignments as $assignment)
                <section class="rounded-xl border border-neutral-200 p-4">
                    <h3 class="mb-4 text-lg font-semibold">{{ $assignment->name }}</h3>
                    @foreach ($links[$assignment->id] ?? [] as $index => $link)
                        <div class="mb-3 flex flex-wrap items-center gap-2">
                            <input type="text" wire:model="links.{{ $assignment->id }}.{{ $index }}.label" placeholder="Label" aria-label="Label du lien" class="min-w-24 flex-1 rounded-lg border border-neutral-200 p-3 text-sm">
                            <input type="url" wire:model="links.{{ $assignment->id }}.{{ $index }}.url" placeholder="https://..." aria-label="URL du lien" class="min-w-40 flex-[2] rounded-lg border border-neutral-200 p-3 text-sm">
                            <button type="button" wire:click="removeLink({{ $assignment->id }}, {{ $index }})" class="p-3 text-main-red" title="Supprimer le lien" aria-label="Supprimer le lien">✕</button>

                        </div>
                    @endforeach
                    <button type="button" wire:click="addLink({{ $assignment->id }})" class="text-sm font-medium text-main-red hover:underline" title="Ajouter un lien">+ Ajouter un lien</button>
                </section>
            @empty
                <p class="text-sm text-text-light">Aucun devoir assigné.</p>
            @endforelse
        </div>

        @if ($errors->any())
            <p class="mt-4 text-sm text-main-red">Veuillez renseigner un label et une URL valide pour chaque lien.</p>
        @endif
        <button type="submit" class="btn-main mt-6 w-full" title="Enregistrer les liens" wire:loading.attr="disabled">Enregistrer</button>
    </form>
</x-modals.base>
