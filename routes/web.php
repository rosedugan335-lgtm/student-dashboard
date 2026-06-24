<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\StudentController; // to access student model/data

Route::redirect('/', '/todos');
Route::resource('todos', TodoController::class);

Route::get('/admin', function () {
    return view('admin.index');
});

Route::get('/admin/students', function () {
    return view('admin.students');
});

// Route::resource('students', StudentController::class);
