<?php

namespace Database\Seeders;

use App\Enums\EnumsAttendanceRole;
use App\Models\Assignment;
use App\Models\Contact;
use App\Models\Invitation;
use App\Models\Jiri;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        //******************************* JIRIS *******************************************//
        $myriam = User::factory()->create([
            'firstname' => 'Myriam',
            'lastname' => 'Dupont',
            'email' => 'm@d.com',
        ]);

        $contact = $myriam->contacts()->create([
            'firstname' => $myriam->firstname,
            'lastname' => $myriam->lastname,
            'email' => $myriam->email,
            'slug' => Str::slug($myriam->firstname . ' ' . $myriam->lastname),
        ]);

        $myriam->contact_id = $contact->id;
        $myriam->save();


        $jiriMyriamNames = [
            'Design Web - Juin 2027',
            'Design Web - Aout 2026',
            'Design Web - Juin 2026',
            'Design Web - Aout 2025',
            'Design Web - Juin 2025',
        ];
        foreach ($jiriMyriamNames as $name) {
            Jiri::factory()->create([
                'name' => $name,
                'slug'=> Str::slug($name),
                'user_id' => $myriam->id,
            ]);
        }

        $dominique = User::factory()->create([
            'firstname' => 'Dominique',
            'lastname' => 'Vilain',
            'email' => 'd@v.com',
        ]);

        $contact = $dominique->contacts()->create([
            'firstname' => $dominique->firstname,
            'lastname' => $dominique->lastname,
            'email' => $dominique->email,
            'slug' => Str::slug($dominique->firstname . ' ' . $dominique->lastname),
        ]);

        $dominique->contact_id = $contact->id;
        $dominique->save();

        $jiriDominiqueNames = [
            'Projet Web - Juin 2027',
            'Projet Web - Aout 2026',
            'Projet Web - Juin 2026',
            'Projet Web - Aout 2025',
            'Projet Web - Juin 2025',
        ];
        foreach ($jiriDominiqueNames as $name) {
            Jiri::factory()->create([
                'name' => $name,
                'slug'=> Str::slug($name),
                'user_id' => $dominique->id,
            ]);
        }

        //******************************* CONTACTS *******************************************//

        $myriamContacts = Contact::factory(10)->create([
            'user_id' => $myriam->id,
        ]);

        $dominiqueContacts = Contact::factory(10)->create([
            'user_id' => $dominique->id,
        ]);


        //******************************* PROJETS *******************************************//

        $project1 = Project::create([
            'user_id' => $myriam->id,
            'name' => 'Portfolio',
            'description' => 'Créer un portfolio personnel présentant les travaux de l’étudiant avec Wordpress.',
            'brief_url' => 'https://example.com/brief/portfolio',
        ]);

        $project1->tasks()->createMany([
            ['label' => 'Créer le moodboard'],
            ['label' => 'Créer la maquette Figma'],
            ['label' => 'Utiliser ACF pro'],
        ]);

        $project2 = Project::create([
            'user_id' => $myriam->id,
            'name' => 'Site reproduction',
            'description' => 'Reproduire fidèlement une interface web existante.',
            'brief_url' => 'https://example.com/brief/reproduction',
        ]);

        $project2->tasks()->createMany([
            ['label' => 'Analyser la structure du site'],
            ['label' => 'Reproduire la mise en page'],
            ['label' => 'Rendre le site responsive'],
        ]);

        $project3 = Project::create([
            'user_id' => $myriam->id,
            'name' => 'CV',
            'description' => 'Reproduire fidèlement une interface web existante mais en modifiant les infos pour faire un cv.',
            'brief_url' => 'https://example.com/brief/reproduction',
        ]);

        $project3->tasks()->createMany([
            ['label' => 'Analyser la structure du site'],
            ['label' => 'Reproduire la mise en page'],
            ['label' => 'Rendre le site responsive'],
        ]);


        $project4 = Project::create([
            'user_id' => $dominique->id,
            'name' => 'Jiri',
            'description' => 'Créer une application web qui permet au Jury de noter des évalués.',
            'brief_url' => 'https://example.com/brief/cv',
        ]);

        $project4->tasks()->createMany([
            ['label' => 'Créer la structure HTML'],
            ['label' => 'Créer la mise en page CSS'],
            ['label' => 'Ajouter les interactions JavaScript'],
        ]);

        $project5 = Project::create([
            'user_id' => $dominique->id,
            'name' => 'TFE',
            'description' => 'Travail de fin d‘étude où l‘étudiant fait une application web/mobile aux choix.',
            'brief_url' => 'https://example.com/brief/cv',
        ]);

        $project5->tasks()->createMany([
            ['label' => 'Créer la structure HTML'],
            ['label' => 'Créer la mise en page CSS'],
            ['label' => 'Ajouter les interactions JavaScript'],
            ['label' => 'Créer la structure HTML'],
            ['label' => 'Créer la mise en page CSS'],
            ['label' => 'Ajouter les interactions JavaScript'],
            ['label' => 'Créer la structure HTML'],
            ['label' => 'Créer la mise en page CSS'],
            ['label' => 'Ajouter les interactions JavaScript'],
        ]);

    }

}
