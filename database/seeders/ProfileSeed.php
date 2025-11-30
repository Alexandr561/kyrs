<?php

namespace Database\Seeders;


use App\Models\Profile;
use App\Models\Worker;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProfileSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $workers = Worker::all();

        foreach ($workers as $worker) {
            Profile::factory()->create([
                'worker_id' => $worker->id // Гарантированно уникальный
            ]);

////        $posts = \App\Models\Post::factory()->count(5)->create();
//            Profile::factory(25)->create();
        }
    }
}
