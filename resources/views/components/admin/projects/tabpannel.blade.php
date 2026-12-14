@props([
    'title',
    'jiri'

])

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3 lg:gap-8">
    <div class="lg:col-span-2">
        <h3 class="text-2xl font-semibold md:text-3xl">{{ $title }}</h3>
        <p class="mt-3 text-sm leading-7 text-text-light md:text-base">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla blandit tellus leo, sit amet bibendum nulla rutrum eget.</p>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
            <a href="#" class="btn-sec text-center" title="Consulter le cahier des charges">Cahier des charges</a>
            <a href="#" class="btn-sec text-center" title="Consulter le projet">Lien vers le projet</a>
            <a href="#" class="btn-sec text-center" title="Consulter le dépôt du projet">Repo</a>
            <a href="#"> <x-svg.edit/></a>
        </div>

        <div class="mt-8">
            <p class="mb-3 block text-lg font-medium">Commentaire</p>
            <p class="w-full rounded-xl border border-neutral-200 bg-light-white p-4 outline-none">Un gentil commentaire sur cet elève ! GG</p>
        </div>
    </div>

    <aside class="flex flex-col gap-5 self-stretch rounded-2xl border border-neutral-200 bg-white p-5 lg:col-span-1 lg:p-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <span class="block text-sm text-text-light">Évaluateur</span>
                <span class="mt-1 block text-lg font-semibold">Andrew Garfield</span>
            </div>
            <button type="button" @click="$dispatch('open-drawer', { form: 'evaluation.students.list' })"  title="Changer d'étudiant">
                <x-svg.up-down-arrow />
            </button>
        </div>

        <div class="flex items-center justify-between gap-4 pt-5">
            <span class="text-sm text-text-light">Cote du {{ $title }}</span>
            <span class="shrink-0 text-3xl font-semibold text-main-red">12/20</span>
        </div>
        <div class=" mt-auto pt-5">
            <a href="#" class="btn-main block w-full text-center" title="Supprimer le projet">Supprimer le projet</a>
        </div>

    </aside>
</div>
