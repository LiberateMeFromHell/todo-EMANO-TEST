<?php

use App\Http\Controllers\TodoController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('todos.index');
});

Route::get('/admin', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/admin/students', [StudentController::class, 'index'])->name('admin.students');


Route::resource('todos', TodoController::class);

//students routes
Route::get('students/', [StudentController::class, 'index']);
//find by id
Route::get('students/{id}', [StudentController::class, 'show']);

