<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::create([
            'name' => 'Portfolio',
            'description' => 'Projet Wordpress qui présente les travaux des étudiants',
            'brief_url' => 'This is a brief of the current Project',
        ]);
        Project::create([
            'name' => 'Cv',
            'description' => 'Projet qui met l‘accent sur les compétences pour décortiquer le squelette d‘un site et le reconstruire',
            'brief_url' => 'This is a brief of the current Project',
        ]);
        Project::create([
            'name' => 'Le vieux moulin',
            'description' => 'Projet client fait avec Wordpress',
            'brief_url' => 'This is a brief of the current Project',
        ]);
    }
}
