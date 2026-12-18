<?php

use App\Http\Controllers\CrosshairController;
use App\Http\Controllers\SavedCrosshairController;
use App\Http\Controllers\SavedSensitivityController;
use App\Http\Controllers\SensitivityController;
use Illuminate\Support\Facades\Route;

Route::get('/', CrosshairController::class)->name('home');
Route::get('citlivost', SensitivityController::class)->name('sensitivity');

Route::middleware(['auth'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');

    Route::get('moje-crosshairy', [SavedCrosshairController::class, 'index'])->name('crosshairs.index');
    Route::get('moje-crosshairy/{crosshair}', [SavedCrosshairController::class, 'show'])->name('crosshairs.show');

    Route::middleware('throttle:60,1')->group(function () {
        Route::post('moje-crosshairy', [SavedCrosshairController::class, 'store'])->name('crosshairs.store');
        Route::patch('moje-crosshairy/{crosshair}', [SavedCrosshairController::class, 'update'])->name('crosshairs.update');
        Route::delete('moje-crosshairy/{crosshair}', [SavedCrosshairController::class, 'destroy'])->name('crosshairs.destroy');
    });

    Route::get('moje-citlivosti', [SavedSensitivityController::class, 'index'])->name('sensitivity-setups.index');
    Route::get('moje-citlivosti/{setup}', [SavedSensitivityController::class, 'show'])->name('sensitivity-setups.show');

    Route::middleware('throttle:60,1')->group(function () {
        Route::post('moje-citlivosti', [SavedSensitivityController::class, 'store'])->name('sensitivity-setups.store');
        Route::patch('moje-citlivosti/{setup}', [SavedSensitivityController::class, 'update'])->name('sensitivity-setups.update');
        Route::delete('moje-citlivosti/{setup}', [SavedSensitivityController::class, 'destroy'])->name('sensitivity-setups.destroy');
    });
});

require __DIR__.'/settings.php';
