<?php

use App\Http\Controllers\DiscoveryController;
use App\Http\Controllers\PlantInfoController;
use App\Http\Controllers\PlantSpotController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SpeciesController;
use Illuminate\Support\Facades\Route;

// Úvodní stránka: přihlášený uživatel jde rovnou na mapu, ostatní na přihlášení
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    // Hlavní obrazovka s mapou (název "dashboard" zůstává kvůli přesměrování po přihlášení)
    Route::get('/map', [PlantSpotController::class, 'map'])->name('dashboard');

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // API pro mapu a našeptávač rostlin (omezeno počtem požadavků za minutu)
    Route::middleware('throttle:120,1')->group(function () {
        Route::get('/api/spots', [PlantSpotController::class, 'inBounds'])->name('spots.bounds');
        Route::get('/api/species/search', [SpeciesController::class, 'search'])->name('species.search');
        Route::get('/api/plants/info', [PlantInfoController::class, 'show'])->name('plants.info');
        Route::get('/api/discoveries', [DiscoveryController::class, 'index'])->name('discoveries.index');
    });

    Route::post('/api/spots', [PlantSpotController::class, 'store'])
        ->middleware('throttle:30,1')
        ->name('spots.store');

    // Smazání vlastní rostliny a zalogování cizí
    Route::delete('/api/spots/{spot}', [PlantSpotController::class, 'destroy'])->name('spots.destroy');
    Route::post('/api/spots/{spot}/discoveries', [DiscoveryController::class, 'store'])
        ->middleware('throttle:30,1')
        ->name('discoveries.store');
});

require __DIR__.'/auth.php';
