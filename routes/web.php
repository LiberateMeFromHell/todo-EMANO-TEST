<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('todos.index');
});

Route::resource('todos', TodoController::class);

//students routes
Route::get('students/', [StudentController::class, 'index']);
//find by id
Route::get('students/{id}', [StudentController::class, 'show']);

