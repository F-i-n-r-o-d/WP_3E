<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCrosshairRequest;
use App\Http\Requests\UpdateCrosshairRequest;
use App\Models\Crosshair;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The crosshairs a logged-in user saved (FR-12): the "Moje crosshairy" list, saving from the crosshair page,
 * opening one back in the crosshair page, renaming and deleting.
 */
class SavedCrosshairController extends Controller
{
    /**
     * Show the user's saved crosshairs, the last changed first.
     */
    public function index(Request $request): Response
    {
        return Inertia::render('crosshairs/index', [
            'crosshairs' => $request->user()->crosshairs()
                ->latest('updated_at')
                ->latest('id')
                ->get(['id', 'name', 'game', 'settings', 'updated_at']),
        ]);
    }

    /**
     * Save the crosshair from the crosshair page and keep editing it there.
     */
    public function store(StoreCrosshairRequest $request): RedirectResponse
    {
        $game = $request->validatedGame();

        $crosshair = $request->user()->crosshairs()->create([
            'name' => $request->validated('name'),
            'game' => $game->id(),
            'settings' => $request->settings($game),
            'code' => $request->code(),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Crosshair saved.')]);

        return to_route('crosshairs.show', $crosshair);
    }

    /**
     * Open a saved crosshair in the crosshair page.
     */
    public function show(Crosshair $crosshair): Response
    {
        Gate::authorize('view', $crosshair);

        return Inertia::render('crosshair', [
            'saved' => $crosshair->only(['id', 'name', 'game', 'settings', 'code']),
        ]);
    }

    /**
     * Rename a saved crosshair, or replace its values with the ones from the crosshair page.
     */
    public function update(UpdateCrosshairRequest $request, Crosshair $crosshair): RedirectResponse
    {
        $crosshair->name = $request->validated('name');

        if ($request->changesSettings()) {
            $game = $request->validatedGame();
            $crosshair->game = $game->id();
            $crosshair->settings = $request->settings($game);
            $crosshair->code = $request->code();
        }

        $crosshair->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Changes saved.')]);

        return back();
    }

    /**
     * Delete a saved crosshair.
     */
    public function destroy(Crosshair $crosshair): RedirectResponse
    {
        Gate::authorize('delete', $crosshair);

        $crosshair->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Crosshair deleted.')]);

        return to_route('crosshairs.index');
    }
}
