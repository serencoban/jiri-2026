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

        Contact::factory(10)->create();


        //******************************* PROJETS *******************************************//

        Project::create([
            'user_id'=>$dominique->id,
            'name' => 'Portfolio',
            'description' => 'Projet Wordpress qui présente les travaux des étudiants',
            'brief_url' => 'https://example.com/brief/portfolio',
        ]);
        Project::create([
            'user_id'=>$dominique->id,
            'name' => 'Cv',
            'description' => 'Projet qui met l‘accent sur les compétences pour décortiquer le squelette d‘un site et le reconstruire',
            'brief_url' => 'https://example.com/brief/portfolio',
        ]);
        Project::create([
            'user_id'=>$myriam->id,
            'name' => 'Le vieux moulin',
            'description' => 'Projet client fait avec Wordpress',
            'brief_url' => 'https://example.com/brief/portfolio',
        ]);
    }

}
