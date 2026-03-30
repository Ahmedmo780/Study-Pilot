<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TimerController;
use App\Http\Controllers\SuggestionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Dashboard routes (protected)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/generate-schedule', [DashboardController::class, 'generateSchedule'])->name('dashboard.generate-schedule');
});

// Subject routes (protected)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');
    Route::get('/subjects/create', [SubjectController::class, 'create'])->name('subjects.create');
    Route::post('/subjects', [SubjectController::class, 'store'])->name('subjects.store');
    Route::get('/subjects/{subject}/edit', [SubjectController::class, 'edit'])->name('subjects.edit');
    Route::put('/subjects/{subject}', [SubjectController::class, 'update'])->name('subjects.update');
    Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy'])->name('subjects.destroy');
});

// Timer routes (protected)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/timer', [TimerController::class, 'index'])->name('timer');
    Route::post('/timer/start', [TimerController::class, 'start'])->name('timer.start');
    Route::post('/timer/end', [TimerController::class, 'end'])->name('timer.end');
    Route::get('/timer/status', [TimerController::class, 'status'])->name('timer.status');
});

// Suggestion routes (protected)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/suggestions', [SuggestionController::class, 'index'])->name('suggestions');
    Route::get('/stress-tips', [SuggestionController::class, 'stressTips'])->name('stress-tips');
});

// Profile routes (protected)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Teacher management routes (only users with teacher role)
Route::middleware(['auth', 'verified', \App\Http\Middleware\EnsureUserIsTeacher::class])->prefix('teacher')->group(function () {
    Route::get('/', [\App\Http\Controllers\TeacherController::class, 'dashboard'])->name('teacher.dashboard');
    Route::get('/students', [\App\Http\Controllers\TeacherController::class, 'students'])->name('teacher.students');
    Route::get('/students/{user}', [\App\Http\Controllers\TeacherController::class, 'showStudent'])->name('teacher.students.show');
    Route::get('/lessons', [\App\Http\Controllers\TeacherController::class, 'lessons'])->name('teacher.lessons');
    Route::get('/sessions', [\App\Http\Controllers\TeacherController::class, 'sessions'])->name('teacher.sessions');
});

require __DIR__.'/auth.php';
