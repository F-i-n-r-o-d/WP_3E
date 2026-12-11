<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class SpeciesController extends Controller
{
    // Našeptávač rostlin přes veřejné API GBIF
    public function search(Request $request): JsonResponse
    {
        $query = trim((string) $request->input('q', ''));

        if (mb_strlen($query) < 2) {
            return response()->json([]);
        }

        try {
            $response = Http::timeout(8)->acceptJson()->get('https://api.gbif.org/v1/species/search', [
                'q'              => $query,
                'datasetKey'     => 'd7dddbf4-2cf0-4f39-9b2a-bb099caae36c', // GBIF Backbone (bez duplicit z jiných checklistů)
                'highertaxon_key' => 6,         // 6 = Plantae (jen rostliny)
                'rank'           => 'SPECIES',
                'status'         => 'ACCEPTED',
                'limit'          => 10,
            ]);
        } catch (ConnectionException $e) {
            return response()->json(['message' => 'Služba GBIF je nedostupná.'], 502);
        }

        if ($response->failed()) {
            return response()->json(['message' => 'Služba GBIF vrátila chybu.'], 502);
        }

        $results = collect($response->json('results', []))
            ->filter(fn ($item) => isset($item['key']) && ($item['canonicalName'] ?? $item['scientificName'] ?? null))
            ->map(function ($item) {
                // 1. Zkusíme najít anglický název v poli vernacularNames ('eng' nebo 'en')
                $vernaculars = collect($item['vernacularNames'] ?? []);
                $englishEntry = $vernaculars->first(function ($v) {
                    return in_array(strtolower($v['language'] ?? ''), ['eng', 'en']);
                });

                // 2. Pokud tam není, vezmeme přímý klíč vernacularName (nebo první dostupný lidový název)
                $commonName = $englishEntry['vernacularName']
                    ?? $item['vernacularName']
                    ?? ($vernaculars->first()['vernacularName'] ?? null);

                return [
                    'gbif_key'        => $item['key'],
                    'scientific_name' => $item['canonicalName'] ?? $item['scientificName'],
                    'common_name'     => $commonName,
                    'family'          => $item['family'] ?? null,
                    'genus'           => $item['genus'] ?? null,
                ];
            })
            ->unique('gbif_key')
            ->values();

        return response()->json($results);
    }
}
