<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\WorkoutController;
use App\Http\Controllers\WorkoutExerciseController;
use App\Http\Controllers\WorkoutSetController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? to_route('dashboard') : view('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // FP4–FP7 – cviky
    Route::resource('exercises', ExerciseController::class)->except('show');

    // FP8–FP12 – tréninky, cviky v tréninku a série
    Route::resource('workouts', WorkoutController::class);
    Route::post('/workouts/{workout}/exercises', [WorkoutExerciseController::class, 'store'])->name('workouts.exercises.store');
    Route::patch('/workout-exercises/{workoutExercise}', [WorkoutExerciseController::class, 'update'])->name('workout-exercises.update');
    Route::delete('/workout-exercises/{workoutExercise}', [WorkoutExerciseController::class, 'destroy'])->name('workout-exercises.destroy');
    Route::patch('/workout-exercises/{workoutExercise}/move/{direction}', [WorkoutExerciseController::class, 'move'])
        ->whereIn('direction', ['up', 'down'])->name('workout-exercises.move');
    Route::post('/workout-exercises/{workoutExercise}/sets', [WorkoutSetController::class, 'store'])->name('sets.store');
    Route::patch('/sets/{set}', [WorkoutSetController::class, 'update'])->name('sets.update');
    Route::delete('/sets/{set}', [WorkoutSetController::class, 'destroy'])->name('sets.destroy');

    // FP13–FP16 – statistiky
    Route::get('/statistics', StatisticsController::class)->name('statistics');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
