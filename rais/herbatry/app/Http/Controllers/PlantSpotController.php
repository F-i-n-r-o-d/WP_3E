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

        $spots = PlantSpot::with(['species', 'user:id,name'])
            ->when($request->filled(['south', 'north', 'west', 'east']), function ($query) use ($bounds) {
                $query->whereBetween('latitude', [$bounds['south'], $bounds['north']])
                      ->whereBetween('longitude', [$bounds['west'], $bounds['east']]);
            })
            ->latest()
            ->limit(self::MAX_SPOTS)
            ->get()
            ->map(fn (PlantSpot $spot) => $this->transform($spot))
            ->values();

        return response()->json($spots);
    }

    // Uložení nového nálezu (fotka + druh + poloha)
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

        return response()->json($this->transform($spot), 201);
    }

    private function transform(PlantSpot $spot): array
    {
        return [
            'id'         => $spot->id,
            'latitude'   => (float) $spot->latitude,
            'longitude'  => (float) $spot->longitude,
            'photo_url'  => $spot->photo_path ? Storage::disk('public')->url($spot->photo_path) : null,
            'author'     => $spot->user?->name ?? 'Neznámý uživatel',
            'created_at' => $spot->created_at?->format('j. n. Y'),
            'species'    => [
                'common_name'     => $spot->species?->common_name,
                'scientific_name' => $spot->species?->scientific_name,
                'family'          => $spot->species?->family,
                'genus'           => $spot->species?->genus,
            ],
        ];
    }
}
