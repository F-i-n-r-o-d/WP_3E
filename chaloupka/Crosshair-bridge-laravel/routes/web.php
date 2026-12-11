<?php

use App\Http\Controllers\CrosshairController;
use App\Http\Controllers\SensitivityController;
use Illuminate\Support\Facades\Route;

Route::get('/', CrosshairController::class)->name('home');
Route::get('citlivost', SensitivityController::class)->name('sensitivity');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
