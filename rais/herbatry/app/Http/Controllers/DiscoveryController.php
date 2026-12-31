<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDiscoveryRequest;
use App\Models\Discovery;
use App\Models\PlantSpot;
use App\Support\Geo;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DiscoveryController extends Controller
{
    // "Nalezené rostliny" – logy přihlášeného uživatele
    public function index(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $items = Discovery::where('user_id', $userId)
            ->whereHas('plantSpot')
            ->with(['plantSpot' => fn ($q) => $q->with(['species', 'user:id,name'])->withCount('discoveries')])
            ->latest()
            ->get()
            ->map(function (Discovery $d) {
                $spot = $d->plantSpot;
                $spot->logged_by_me = true;

                return [
                    'id'        => $d->id,
                    'comment'   => $d->comment,
                    'photo_url' => '/storage/'.ltrim($d->photo_path, '/'),   // relativní cesta funguje na každé adrese (localhost, IP v síti…)
                    'logged_at' => $d->created_at?->format('j. n. Y'),
                    'spot'      => $spot->toApiArray(),
                ];
            })
            ->values();

        return response()->json($items);
    }

    // Zalogování cizí rostliny (fotka + poznámka) – jen když stojím u ní
    public function store(StoreDiscoveryRequest $request, PlantSpot $spot): JsonResponse
    {
        $user = $request->user();

        if ($spot->user_id === $user->id) {
            return $this->fail('spot', 'Vlastní rostlinu zalogovat nemůžete – ta je už vaše.');
        }

        if ($spot->discoveries()->where('user_id', $user->id)->exists()) {
            return $this->fail('spot', 'Tuto rostlinu už máte zalogovanou.');
        }

        if (config('herbgo.require_nearby')) {
            $distance = Geo::distanceMeters(
                (float) $request->input('latitude'), (float) $request->input('longitude'),
                $spot->latitude, $spot->longitude
            );
            $radius = config('herbgo.log_radius_m');

            if ($distance > $radius) {
                return $this->fail('location', 'Jste příliš daleko od rostliny (asi '.round($distance).' m). '
                    ."Zalogovat ji můžete, jen když stojíte do {$radius} m od ní.");
            }
        }

        $path = $request->file('photo')->store('discoveries', 'public');

        try {
            Discovery::create([
                'user_id'       => $user->id,
                'plant_spot_id' => $spot->id,
                'photo_path'    => $path,
                'comment'       => $request->input('comment'),
            ]);
        } catch (UniqueConstraintViolationException $e) {
            Storage::disk('public')->delete($path);

            return $this->fail('spot', 'Tuto rostlinu už máte zalogovanou.');
        }

        $spot->load(['species', 'user:id,name'])->loadCount('discoveries');
        $spot->logged_by_me = true;

        return response()->json($spot->toApiArray(), 201);
    }

    private function fail(string $field, string $message): JsonResponse
    {
        return response()->json(['message' => $message, 'errors' => [$field => [$message]]], 422);
    }
}
