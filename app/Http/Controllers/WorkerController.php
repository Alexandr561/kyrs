<?php

namespace App\Http\Controllers;

use App\Http\Requests\workers\WorkerFilter;
use App\Models\Worker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WorkerController extends Controller
{
    public function index(WorkerFilter $filter){
        $data = $filter->validated();
//        Log::debug('Filter data:', $data);

        // Создает экземпляр построителя запросов (Query Builder) для модели Worker
        $workerQuery = Worker::query();

        if (isset($data['name'])) {
            $workerQuery->where('name', 'like', "%{$data['name']}%");
        }
        if (isset($data['surname'])) {
            $workerQuery->where('surname', 'like', "%{$data['surname']}%");
        }
        if (isset($data['email'])) {
            $workerQuery->where('email', 'like', "%{$data['email']}%");
        }   // Или для точного поиска: $workerQuery->where('email', $data['email']);

        if (isset($data['from'])) {
            $workerQuery->where('age', '>=', $data['from']); // >= для чисел
        }
        if (isset($data['to'])) {
            $workerQuery->where('age', '<=', $data['to']); // <= для чисел
        }
        if (isset($data['is_married'])) {
            $workerQuery->where('is_married', true);
        }

//      $workers = Worker::paginate(1);
        $workers = $workerQuery->paginate(3);
        return view('workers.index', [
            'workers' => $workers,
        ]);
    }

    public function show(Worker $worker){
        return view('workers.show', [
            'worker' => $worker
        ]);
    }

    public function create()
    {
        $worker = Worker::all();

        return view('workers.create', [
            'worker' => $worker,
        ]);
    }

    public function store(Request $request)
    {
        // Валидация данных
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:50',
            'surname' => 'required|string|min:2|max:50',
            'email' => 'required|email|unique:workers,email',
            'age' => 'nullable|integer|min:18|max:100',
            'is_married' => 'boolean'
        ]);
        // Преобразуем "1" в true, а отсутствие значения в false
        $validated['is_married'] = isset($validated['is_married']);
        // Создание работника
        Worker::create($validated);
        return redirect()->route('workers.index');
    }

    public function edit(Worker $worker)
    {
        return view('workers.edit', [
            'worker' => $worker
        ]);
    }

    public function update(Request $request, Worker $worker)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:50',
            'surname' => 'required|string|min:2|max:50',
            'email' => 'required|email|unique:workers,email,' . $worker->id,
            'age' => 'nullable|integer|min:18|max:100',
            'is_married' => 'sometimes|boolean'
        ]);

        // Для чекбокса используем has()
        $validated['is_married'] = $request->has('is_married');

        $worker->update($validated);

        return redirect()->route('workers.index');
    }

    public function destroy(Worker $worker)
    {
        $worker->delete();
        return redirect()->route('workers.index');
    }
}
