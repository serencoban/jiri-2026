<?php

use App\Models\Jiri;
use App\Models\Contact;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::evaluator')] class extends Component {

    public Jiri $jiri;
    public Contact $student;

    public function mount(Jiri $jiri, Contact $student): void
    {
        $this->jiri = $jiri;
        $this->student = $student;
    }
};

?>

<div>
    <h1 class="text-3xl font-semibold md:text-4xl">
        {{ $student->firstname }} {{ $student->lastname }}
    </h1>
</div>
