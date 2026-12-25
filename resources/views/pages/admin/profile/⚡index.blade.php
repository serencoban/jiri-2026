<?php

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Layout('layouts::admin', ['title' => 'Profil'])] class extends Component
{
    use WithFileUploads;

    public $image = null;

    #[Computed]
    public function contact()
    {
        return auth()->user()->contact;
    }

    public function updatedImage(): void
    {
        $this->validate(['image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',]);

        $contact = auth()->user()->contacts()
            ->findOrFail(auth()->user()->contact_id);

        $oldImage = $contact->image;

        $contact->update(['image' => $this->processAvatar(),]);

        if ($oldImage) {
            $this->deleteAvatar($oldImage);
        }

        $this->reset('image');
        auth()->user()->unsetRelation('contact');
        unset($this->contact);
        $this->dispatch('toast', message: 'Photo de profil modifiée.', type: 'success');
    }

    private function processAvatar(): string
    {
        $filename = (string) Str::uuid();
        $imageName = $filename . '.' . $this->image->extension();
        $originalPath = $this->image->storeAs('avatars/original', $imageName, 'local');

        if ($originalPath === false) {
            throw new \RuntimeException('Unable to store original image.');
        }

        $original = Image::fromStorage($originalPath, 'local')->orient();

        foreach (config('avatars.sizes') as $name => $size) {
            $path = $original
                ->cover($size['w'], $size['h'])
                ->toWebp()
                ->quality($size['q'])
                ->storePubliclyAs('avatars/' . $name, $filename . '.webp', 'public');

            if ($path === false) {
                throw new \RuntimeException('Unable to store avatar.');
            }
        }

        return $imageName;
    }

    private function deleteAvatar(string $imageName): void
    {
        $filename = pathinfo($imageName, PATHINFO_FILENAME);
        Storage::disk('local')->delete('avatars/original/' . $imageName);

        foreach (config('avatars.sizes') as $name => $size) {
            Storage::disk('public')->delete(
                'avatars/' . $name . '/' . $filename . '.webp'
            );
        }
    }

    public function changeLanguage(string $locale): void
    {
        abort_unless(in_array($locale, ['fr', 'en']), 400);
        session()->put('locale', $locale);
        $this->redirectRoute('profile');
    }
};

?>
<div class="grid grid-cols-1 gap-6 min-h-[calc(100vh-4rem)] lg:grid-cols-12 lg:gap-8">
    <h1 class="sr-only">{{ __('title.profile_page') }}</h1>
    <section class="flex flex-col justify-between rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs sm:p-6 lg:col-span-4 lg:p-8">
        <h2 class="sr-only">{{ __('title.profile_details') }}</h2>
        <div>
            <div class="flex flex-col items-center mb-8 lg:mb-10">
                <div class="relative">
                    <x-generic.avatar :image="$this->contact?->image" size="large" class="h-28 w-28 sm:h-32 sm:w-32 lg:h-36 lg:w-36"/>

                    <label for="profile-image" title="{{ __('actions.edit_pfp') }}" aria-label="{{ __('actions.edit_pfp') }}" class="absolute bottom-1 right-1 flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border-2 border-white bg-main-red text-white transition hover:opacity-80">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m16 3 5 5M4 20l4-1L21 6l-4-4L4 15z"/>
                        </svg>
                    </label>

                    <input type="file" id="profile-image" wire:model="image" accept="image/jpeg,image/png,image/webp" class="hidden" aria-label="{{ __('actions.edit_pfp') }}">
                </div>

                <p wire:loading wire:target="image" class="mt-2 text-sm text-text-light">
                    {{ __('text.pfp_editing') }}
                </p>

                @error('image')
                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="rounded-xl">
                <x-admin.profile.user-info
                    :info="__('text.full_name')"
                    :info_details="auth()->user()->firstname . ' ' . auth()->user()->lastname"
                />
                <x-admin.profile.user-info
                    :info="__('table.email')"
                    :info_details="auth()->user()->email"
                />
                <x-admin.profile.user-info
                    :info="__('text.account_created_at')"
                    :info_details="auth()->user()->created_at->format('d/m/Y')"
                />
                <div class="flex flex-col gap-3 border-b border-neutral-200 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <span class="text-sm text-neutral-500">{{ __('title.language') }}</span>
                    <div class="flex w-fit rounded-lg bg-neutral-100 p-1">
                        <button type="button" wire:click="changeLanguage('fr')" @class(['rounded-md px-3 py-1 text-sm font-medium', 'bg-white shadow-xs' => app()->getLocale() === 'fr', 'text-neutral-500 hover:text-neutral-900' => app()->getLocale() !== 'fr']) aria-pressed="{{ app()->getLocale() === 'fr' ? 'true' : 'false' }}" title="{{ __('text.french') }}" aria-label="{{ __('text.french') }}">FR</button>
                        <button type="button" wire:click="changeLanguage('en')" @class(['rounded-md px-3 py-1 text-sm font-medium', 'bg-white shadow-xs' => app()->getLocale() === 'en', 'text-neutral-500 hover:text-neutral-900' => app()->getLocale() !== 'en']) aria-pressed="{{ app()->getLocale() === 'en' ? 'true' : 'false' }}" title="{{ __('text.english') }}" aria-label="{{ __('text.english') }}">EN</button>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="mt-8 lg:mt-10">
            @csrf
            <button class="btn-main w-full" type="submit">{{ __('auth.logout') }}</button>
        </form>
    </section>

    <section class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs sm:p-6 lg:col-span-8 lg:p-8">
        <h2 class="sr-only">{{ __('title.profile_supp') }}</h2>
        <div class="pb-8">
            <div class="mb-5 sm:mb-6">
                <h3 class="text-xl font-semibold sm:text-2xl">{{ __('title.recent_jiri') }}</h3>
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3 xl:gap-5">
                <x-admin.profile.epreuve-info
                    :title="__('title.numbered_jiri', ['number' => 27])"
                    date="11/09/2027"
                    :link="__('actions.summary')"
                    :link_title="__('actions.view_summary')"
                />
                <x-admin.profile.epreuve-info
                    :title="__('title.numbered_jiri', ['number' => 27])"
                    date="11/09/2027"
                    :link="__('actions.summary')"
                    :link_title="__('actions.view_summary')"
                />
                <x-admin.profile.epreuve-info
                    :title="__('title.numbered_jiri', ['number' => 27])"
                    date="11/09/2027"
                    :link="__('actions.summary')"
                    :link_title="__('actions.view_summary')"
                />
            </div>
        </div>

        <div class="pt-8 lg:pt-10">
            <div class="mb-5 sm:mb-6">
                <h3 class="text-xl font-semibold sm:text-2xl">{{ __('title.upcoming_jiri') }}</h3>
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3 xl:gap-5">
                <x-admin.profile.epreuve-info
                    :title="__('title.numbered_jiri', ['number' => 27])"
                    date="11/09/2027"
                    :link="__('actions.edit_jiri')"
                    :link_title="__('actions.edit_jiri')"
                />
                <x-admin.profile.epreuve-info
                    :title="__('title.numbered_jiri', ['number' => 27])"
                    date="11/09/2027"
                    :link="__('actions.edit_jiri')"
                    :link_title="__('actions.edit_jiri')"
                />
                <x-admin.profile.epreuve-info
                    :title="__('title.numbered_jiri', ['number' => 27])"
                    date="11/09/2027"
                    :link="__('actions.edit_jiri')"
                    :link_title="__('actions.edit_jiri')"
                />
            </div>
        </div>
    </section>
</div>
