    @props([
        'title',
    ])

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3 lg:gap-8">
        <div class="lg:col-span-2">
            <h3 class="text-2xl font-semibold md:text-3xl">{{ $title }}</h3>
            <p class="mt-2 text-sm leading-6 text-text-light md:text-base">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla blandit tellus leo, sit amet bibendum nulla rutrum eget.</p>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="#" class="btn-sec">Lien vers le projet</a>
                <a href="#" class="btn-sec">Cahier des charges</a>
                <a href="#" class="btn-sec">Repo</a>
            </div>

            <div class="mt-8">
                <label for="assignment-com" class="mb-3 block text-lg font-medium">Commentaire</label>
                <textarea name="assignment-com" id="assignment-com" cols="30" rows="8" class="w-full rounded-xl border border-neutral-200 bg-light-white p-4 outline-none" placeholder="Un gentil commentaire..."></textarea>
            </div>
        </div>
        <aside class="flex flex-col gap-6 lg:gap-8">
            <div class="flex flex-col rounded-2xl border border-neutral-200 bg-white p-5 lg:col-span-1 lg:p-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="block text-sm text-text-light">Évaluateur</span>
                        <span class="mt-1 block text-lg font-semibold">Andrew Garfield</span>
                    </div>
                </div>
                <div class="mt-8">
                    <span class="block text-sm text-text-light">Côte du {{ $title }}</span>
                    <span class="mt-1 block text-2xl font-semibold text-main-red">12/20</span>
                </div>
            </div>
            <div class="flex flex-col rounded-2xl border border-neutral-200 bg-white p-5 lg:col-span-1 lg:p-6">
                <form action="" method="post">
                    <div class="flex gap-4">
                        <input type="radio" name="save" id="private-save">
                        <div>
                            <label class="font-medium"  for="private-save">Sauvegarder en privé</label>
                            <p class=" text-sm text-text-light">Enregistrer ses points sans l’envoyer aux professeurs</p>
                        </div>
                    </div>
                    <div class="flex gap-4 my-4">
                        <input type="radio" name="save" id="public-save">
                        <div>
                            <label class="font-medium" for="public-save">Sauvegarder et envoyer</label>
                            <p class="text-sm text-text-light">Enregistrer ses points et les envoyés vers les professeurs</p>
                        </div>
                    </div>
                    <button class="btn-main w-full" type="submit">Sauvegarder</button>
                </form>
            </div>
        </aside>
    </div>
