<?php

use App\Models\Jiri;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::evaluators', ['title'=>'Evaluation Jiri 2027'])] class extends Component {

    public Jiri $jiri;
    public string $studentSearch = '';

    public function mount(Jiri $jiri): void
    {
        $this->jiri = $jiri;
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
};

?>

<div>
    <h1>hello</h1>
</div>
