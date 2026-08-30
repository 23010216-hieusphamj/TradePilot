<?php

use App\Http\Controllers\LessonController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('courses.index');
})->name('home');

Route::get('/khoa-hoc', [LessonController::class, 'courses'])->name('courses.index');

// Bài học
Route::get('/khoa-hoc/{course:slug}/bai-hoc/{lesson:slug}', [LessonController::class, 'show'])
    ->name('lessons.show');

Route::post('/bai-hoc/{lesson}/ghi-chu', [LessonController::class, 'saveNote'])
    ->name('lessons.notes.save')
    ->middleware('auth');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';