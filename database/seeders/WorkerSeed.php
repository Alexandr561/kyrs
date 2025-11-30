<?php

namespace Database\Seeders;


use App\Models\Worker;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WorkerSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
//        $posts = \App\Models\Post::factory()->count(5)->create();
        Worker::factory(25)->create();
    }
}
