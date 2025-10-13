<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/sampledashboard',[TaskController::class, 'getDashboard'])->name('sampledashboard');
//Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
Route::get('/form',[TaskController::class, 'viewForm'])->name('sampleform');
Route::get('/table',[TaskController::class, 'getAllTasks'])->name('tasklist');

Route::get('/calendar', [TaskController::class, 'sampleCalendar'])->name('samplecalendar');
//Route::get('')

Route::post('/teststore', [TaskController::class, 'store']);

//TRIAL

Route::get('/tasks/{id}/edit', [TaskController::class, 'sampleEdit'])->name('sampleedit');

//Route::get('/edit', [TaskController::class, 'sampleEdit'])->name('sampleedit');// wait lang

Route::put('/tasks/{id}', [TaskController::class, 'update'])->name('tasks.update');

Route::get('/tasks/{id}/editform', [TaskController::class, 'formUpdate'])->name('updateform');


require __DIR__.'/auth.php';
