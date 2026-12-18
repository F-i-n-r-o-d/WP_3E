<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSensitivitySetupRequest;
use App\Http\Requests\UpdateSensitivitySetupRequest;
use App\Models\SensitivitySetup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The sensitivity setups a logged-in user saved: the "Moje citlivosti" list, saving from the sensitivity page,
 * opening one back in the sensitivity page, renaming and deleting. Works like {@see SavedCrosshairController}.
 */
class SavedSensitivityController extends Controller
{
    /**
     * Show the user's saved setups, the last changed first.
     */
    public function index(Request $request): Response
    {
        return Inertia::render('sensitivity-setups/index', [
            'setups' => $request->user()->sensitivitySetups()
                ->latest('updated_at')
                ->latest('id')
                ->get(['id', 'name', 'source_game', 'sens', 'dpi', 'target_dpi', 'updated_at']),
        ]);
    }

    /**
     * Save the setup from the sensitivity page and keep editing it there.
     */
    public function store(StoreSensitivitySetupRequest $request): RedirectResponse
    {
        $setup = $request->user()->sensitivitySetups()->create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Sensitivity saved.')]);

        return to_route('sensitivity-setups.show', $setup);
    }

    /**
     * Open a saved setup in the sensitivity page.
     */
    public function show(SensitivitySetup $setup): Response
    {
        Gate::authorize('view', $setup);

        return Inertia::render('sensitivity', [
            'saved' => $setup->only(['id', 'name', 'source_game', 'sens', 'dpi', 'target_dpi']),
        ]);
    }

    /**
     * Rename a saved setup, or replace its values with the ones from the sensitivity page.
     */
    public function update(UpdateSensitivitySetupRequest $request, SensitivitySetup $setup): RedirectResponse
    {
        $values = $request->validated();

        if ($request->changesValues()) {
            $values['target_dpi'] = $request->validated('target_dpi');
        }

        $setup->update($values);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Changes saved.')]);

        return back();
    }

    /**
     * Delete a saved setup.
     */
    public function destroy(SensitivitySetup $setup): RedirectResponse
    {
        Gate::authorize('delete', $setup);

        $setup->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Sensitivity deleted.')]);

        return to_route('sensitivity-setups.index');
    }
}
