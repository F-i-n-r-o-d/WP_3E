<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class CrosshairController extends Controller
{
    /**
     * Show the crosshair converter, the home page of the app.
     */
    public function __invoke(): Response
    {
        return Inertia::render('crosshair');
    }
}
