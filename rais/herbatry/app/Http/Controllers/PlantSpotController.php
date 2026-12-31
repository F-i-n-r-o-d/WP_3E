<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePlantSpotRequest;
use App\Models\PlantSpot;
use App\Models\Species;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlantSpotController extends Controller
{
    // Maximální počet špendlíků vrácených v jednom výřezu mapy
    private const MAX_SPOTS = 500;

    // Hlavní obrazovka s mapou
    public function map()
    {
        return view('spots.map');
    }

    // JSON endpoint pro načítání špendlíků podle viditelného výřezu mapy (bounds)
    public function inBounds(Request $request): JsonResponse
    {
        $bounds = $request->validate([
            'south' => ['nullable', 'numeric', 'between:-90,90'],
            'north' => ['nullable', 'numeric', 'between:-90,90'],
            'west'  => ['nullable', 'numeric', 'between:-180,180'],
            'east'  => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $userId = $request->user()->id;

        $spots = PlantSpot::with(['species', 'user:id,name'])
            ->withCount('discoveries')
            ->withExists(['discoveries as logged_by_me' => fn ($q) => $q->where('user_id', $userId)])
            ->when($request->filled(['south', 'north', 'west', 'east']), function ($query) use ($bounds) {
                $query->whereBetween('latitude', [$bounds['south'], $bounds['north']])
                      ->whereBetween('longitude', [$bounds['west'], $bounds['east']]);
            })
            ->latest()
            ->limit(self::MAX_SPOTS)
            ->get()
            ->map(fn (PlantSpot $spot) => $spot->toApiArray())
            ->values();

        return response()->json($spots);
    }

    // Uložení nového nálezu (fotka + druh + poloha z GPS)
    public function store(StorePlantSpotRequest $request): JsonResponse
    {
        $data = $request->validated();

        $species = Species::updateOrCreate(
            ['gbif_key' => $data['gbif_key']],
            [
                'scientific_name' => $data['scientific_name'],
                'common_name'     => $data['common_name'] ?? null,
                'family'          => $data['family'] ?? null,
                'genus'           => $data['genus'] ?? null,
            ]
        );

        $path = $request->file('photo')->store('spots', 'public');

        $spot = PlantSpot::create([
            'user_id'    => $request->user()->id,
            'species_id' => $species->id,
            'latitude'   => $data['latitude'],
            'longitude'  => $data['longitude'],
            'photo_path' => $path,
        ]);

        $spot->load(['species', 'user:id,name']);

        return response()->json($spot->toApiArray(), 201);
    }

    // Smazání rostliny – může jen ten, kdo ji přidal
    public function destroy(Request $request, PlantSpot $spot): JsonResponse
    {
        abort_unless($spot->user_id === $request->user()->id, 403, 'Rostlinu může smazat jen ten, kdo ji přidal.');

        // Smažeme i soubory s fotkami (rostliny i všech logů)
        $paths = $spot->discoveries()->pluck('photo_path')->push($spot->photo_path)->filter()->all();

        $spot->discoveries()->delete();
        $spot->delete();

        Storage::disk('public')->delete($paths);

        return response()->json(['deleted' => true]);
    }
}
