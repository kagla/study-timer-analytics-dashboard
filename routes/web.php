<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudySessionController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TimerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/timer', [TimerController::class, 'index'])->name('timer');

    Route::resource('subjects', SubjectController::class)->except(['show']);

    Route::post('/api/study-sessions', [StudySessionController::class, 'store'])->name('api.study-sessions.store');
    Route::patch('/api/study-sessions/{studySession}', [StudySessionController::class, 'update'])->name('api.study-sessions.update');
    Route::delete('/api/study-sessions/{studySession}', [StudySessionController::class, 'destroyApi'])->name('api.study-sessions.destroy');

    Route::get('/study-sessions', [StudySessionController::class, 'index'])->name('study-sessions.index');
    Route::delete('/study-sessions/{studySession}', [StudySessionController::class, 'destroy'])->name('study-sessions.destroy');
});

require __DIR__.'/auth.php';
