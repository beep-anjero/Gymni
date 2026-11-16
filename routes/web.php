<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\WorkoutController;
use App\Http\Controllers\WorkoutPlanController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/plan', [WorkoutPlanController::class, 'index'])->name('plan.index');
    Route::post('/plan/days/{day}/exercises', [WorkoutPlanController::class, 'storeExercise'])->name('plan.exercises.store');
    Route::patch('/plan/days/{day}/exercises/{plan}', [WorkoutPlanController::class, 'updateExercise'])->name('plan.exercises.update');
    Route::delete('/plan/days/{day}/exercises/{plan}', [WorkoutPlanController::class, 'destroyExercise'])->name('plan.exercises.destroy');
    Route::post('/plan/days/{day}/exercises/{plan}/move', [WorkoutPlanController::class, 'moveExercise'])->name('plan.exercises.move');
    Route::get('/workout', [WorkoutController::class, 'index'])->name('workout.index');
    Route::post('/workout/start', [WorkoutController::class, 'start'])->name('workout.start');
    Route::post('/workout/sets/{set}/complete', [WorkoutController::class, 'completeSet'])->name('workout.sets.complete');
    Route::post('/workout/sets/{set}/undo', [WorkoutController::class, 'undoSet'])->name('workout.sets.undo');
    Route::post('/workout/{session}/finish', [WorkoutController::class, 'finish'])->name('workout.finish');
    Route::delete('/workout/{session}', [WorkoutController::class, 'discard'])->name('workout.discard');
    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
    Route::get('/history/{session}', [HistoryController::class, 'show'])->name('history.show');
    Route::get('/progress', [ProgressController::class, 'index'])->name('progress.index');
    Route::post('/progress/weight', [ProgressController::class, 'storeWeight'])->name('progress.weight.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
