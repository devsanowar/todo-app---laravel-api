<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StudentController;

Route::get('students', [StudentController::class, 'index'])->name('student.index');
Route::post('students/store', [StudentController::class, 'store'])->name('student.store');
