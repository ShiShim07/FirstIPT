<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UniversityController;

Route::get('/', function () {
    return redirect()->route('colleges');
});

Route::get('/colleges',        [UniversityController::class, 'colleges'])->name('colleges');
Route::get('/programs',        [UniversityController::class, 'programs'])->name('programs');
Route::get('/levels',          [UniversityController::class, 'levels'])->name('levels');
Route::get('/advisers',        [UniversityController::class, 'advisers'])->name('advisers');
Route::get('/students',        [UniversityController::class, 'students'])->name('students');
Route::get('/student-records', [UniversityController::class, 'studentRecords'])->name('student-records');