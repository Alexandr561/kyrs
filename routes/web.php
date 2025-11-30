<?php

use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
//    return view('welcome');
//});
Route::get('/', [\App\Http\Controllers\WorkerController::class, 'index']);


Route::get('/workers', [\App\Http\Controllers\WorkerController::class, 'index'])->name('workers.index');
Route::get('/workers/create', [\App\Http\Controllers\WorkerController::class, 'create'])->name('workers.create');
Route::post('/workers', [\App\Http\Controllers\WorkerController::class, 'store'])->name('workers.store');
Route::get('/workers/{worker}', [\App\Http\Controllers\WorkerController::class, 'show'])->name('workers.show');
Route::get('/workers/{worker}/edit', [\App\Http\Controllers\WorkerController::class, 'edit'])->name('workers.edit');
Route::patch('/workers/{worker}', [\App\Http\Controllers\WorkerController::class, 'update'])->name('workers.update');
Route::delete('/workers/{worker}', [\App\Http\Controllers\WorkerController::class, 'destroy'])->name('workers.destroy');
