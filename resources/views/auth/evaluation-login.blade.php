<?php

use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::auth', ['title' => 'Se connecter'])] class extends Component {

    public string $token = '';

    public function submit(): void
    {
        if ($this->token !== '123456') {
            $this->addError('token', 'Le code PIN est incorrect.');

            return;
        }

        dd('Le token est valide !');
    }
};

?>

<div class="contents">

    <div class="bg-[url('/storage/app/public/auth-bg.png')] bg-cover bg-no-repeat col-span-7 flex items-center">
        <div class="text-white flex flex-col gap-4 items-start p-16">
            <x-svg.double-pencil />
            <h1 class="text-5xl font-medium">{{ __('auth.title_evaluation') }}</h1>
            <p>{{ __('auth.desc_evaluation') }}</p>
        </div>
    </div>

    <div class="col-span-5 p-36 content-center">

        <form wire:submit="submit">

            <x-generic.form.input
                label="Enter your PIN code"
                name="token"
                id="token"
                type="text"
                inputmode="numeric"
                maxlength="6"
                placeholder="ex : 123456"
                wire:model="token"
            />

            <button type="submit" class="btn-main mt-6 w-full">
                Se connecter à la session
            </button>

        </form>

    </div>

</div>

