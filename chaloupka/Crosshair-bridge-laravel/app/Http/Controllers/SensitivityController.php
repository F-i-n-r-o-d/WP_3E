<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class SensitivityController extends Controller
{
    /**
     * Show the mouse sensitivity converter.
     */
    public function __invoke(): Response
    {
        return Inertia::render('sensitivity');
    }
}
