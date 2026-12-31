<?php

namespace App\Http\Controllers;

use App\Models\PlantSpot;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class PlantInfoController extends Controller
{
    // Popis rostliny pro "Atlas rostlin" – krátký text z Wikipedie (česky, jinak anglicky)
    public function show(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $name = trim($data['name']);

        // File cache: funguje bez další konfigurace. Chyby připojení (null) se neukládají.
        $info = Cache::store('file')->remember(
            'plant-info:'.md5(mb_strtolower($name)),
            now()->addDays(7),
            fn () => $this->lookup($name)
        );

        $info ??= ['found' => false, 'error' => true];

        // Počet nálezů na mapě HerbGo není cachovaný – mění se průběžně
        $info['spots_count'] = PlantSpot::whereHas('species', fn ($q) => $q->where('scientific_name', $name))->count();

        return response()->json($info);
    }

    private function lookup(string $name): ?array
    {
        $title = rawurlencode(str_replace(' ', '_', $name));
        $connectionFailed = false;

        foreach (['cs', 'en'] as $lang) {
            try {
                $response = Http::timeout(6)
                    ->withUserAgent('HerbGo/1.0 (skolni projekt; Laravel)')
                    ->acceptJson()
                    ->get("https://{$lang}.wikipedia.org/api/rest_v1/page/summary/{$title}");
            } catch (ConnectionException $e) {
                $connectionFailed = true;
                continue;
            }

            if ($response->successful()
                && $response->json('type') === 'standard'
                && filled($response->json('extract'))) {
                return [
                    'found'       => true,
                    'lang'        => $lang,
                    'title'       => $response->json('title'),
                    'description' => $response->json('description'),
                    'extract'     => $response->json('extract'),
                    'image'       => $response->json('thumbnail.source'),
                    'url'         => $response->json('content_urls.desktop.page'),
                    'source'      => $lang === 'cs' ? 'Wikipedie (česky)' : 'Wikipedia (anglicky)',
                ];
            }
        }

        // Při výpadku sítě nic neukládáme do cache, ať se to příště zkusí znovu
        return $connectionFailed ? null : ['found' => false];
    }
}
