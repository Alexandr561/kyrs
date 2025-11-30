<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Worker;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class ProjectSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $workers = Worker::limit(10)->get();
        $projects = Project::factory(5)->create();

// Привязать работников к проектам
        foreach ($projects as $project) {
            $project->workers()->attach($workers->random(3)); // 3 случайных работника на проект
        }
    }
}
