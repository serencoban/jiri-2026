<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Jiri;
use App\Models\Project;
use Illuminate\Database\Seeder;

class AssignmentSeeder extends Seeder
{
    public function run(): void
    {
        $jiri = Jiri::first();
        $projects = Project::take(3)->get();

        foreach ($projects as $project) {
            Assignment::create([
                'jiri_id' => $jiri->id,
                'project_id' => $project->id,
                'weight' => 30,
            ]);
        }
    }
}
