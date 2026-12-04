<?php

use Illuminate\Support\Facades\Route;

// Dočasná úvodní stránka – nahradí ji autentizace a dashboard.
Route::get('/', fn () => 'Gym Tracker')->name('home');
