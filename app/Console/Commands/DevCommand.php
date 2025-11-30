<?php

namespace App\Console\Commands;

use App\Jobs\SomeJob;
use App\Models\Position;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Worker;
use Illuminate\Console\Command;

class DevCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:dev-command';
//php artisan app:dev-command вызвать комманду
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description123';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        SomeJob::dispatch()->onQueue('some_que');

//        //многие ко многим//
//        $project = Project::find(1);
//        dd($project->workers->toArray());
//        //многие ко многим//
//// Получить работника с его проектами
//        $worker = Worker::with('projects')->find(1);
//        dd($worker->projects);
//// Получить проект с его работниками
//        $project = Project::with('workers')->find(1);
//        dd($project->workers);
//
//// Добавить работника к проекту
//        $project->workers()->attach($workerId);
//// Убрать работника из проекта
//        $project->workers()->detach($workerId);
//// Синхронизировать (заменить всех работников)
//        $project->workers()->sync([1, 2, 3]);

        //один ко многим//
//        $worker = Worker::with('position')->find(25);
//        dd($worker->toArray());
//        $positions = Position::with('workers')->find(2);
//        dd($positions->toArray());
//        или тоже самое
//        $positions = Position::find(1);
//        dd($positions->workers->toArray());

        // один к одному//
//        $worker = Worker::find(26);
//        dd($worker->profile->toArray());
//        получим профиль работника с айди 26
    }
}
//php artisan app:dev-command вызвать комманду
