<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Worker extends Model
{
    protected $guarded = false;

    use HasFactory;
    protected $table = 'workers';
    use SoftDeletes;

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    public function position() {
        return $this->belongsTo(Position::class, 'position_id', 'id'); // у рабочего одна позиция
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_workers');
    }
}

//Получить профиль работника:
//
//$worker = App\Models\Worker::find(1);
//$profile = $worker->profile; // Получаем профиль
//
//echo $profile->phone;
//echo $profile->position;

//Получить работника из профиля:
//
//$profile = App\Models\Profile ::find(1);
//$worker = $profile->worker; // Получаем работника
//
//echo $worker->name;
//echo $worker->email;

//dd($worker->toArray());

//////////////////////////////////////////
//        $worker = Worker::find(26);
//        dd($worker->profile->toArray());
//        получим профиль работника с айди 26
