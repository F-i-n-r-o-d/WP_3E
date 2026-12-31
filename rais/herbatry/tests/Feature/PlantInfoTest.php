<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PlantInfoTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_read_plant_info(): void
    {
        $this->getJson(route('plants.info', ['name' => 'Bellis perennis']))->assertUnauthorized();
    }

    public function test_returns_czech_description_from_wikipedia(): void
    {
        $name = 'Testovana rostlina '.uniqid();

        Http::fake([
            'cs.wikipedia.org/*' => Http::response([
                'type' => 'standard',
                'title' => 'Sedmikráska chudobka',
                'description' => 'druh rostliny',
                'extract' => 'Sedmikráska chudobka je nízká bylina.',
                'thumbnail' => ['source' => 'https://upload.wikimedia.org/x.jpg'],
                'content_urls' => ['desktop' => ['page' => 'https://cs.wikipedia.org/wiki/Sedmikr%C3%A1ska']],
            ]),
        ]);

        $this->actingAs(User::factory()->create())
            ->getJson(route('plants.info', ['name' => $name]))
            ->assertOk()
            ->assertJsonPath('found', true)
            ->assertJsonPath('lang', 'cs')
            ->assertJsonPath('spots_count', 0);
    }

    public function test_falls_back_to_english_and_handles_missing_article(): void
    {
        $name = 'Neznama rostlina '.uniqid();

        Http::fake([
            'cs.wikipedia.org/*' => Http::response([], 404),
            'en.wikipedia.org/*' => Http::response([], 404),
        ]);

        $this->actingAs(User::factory()->create())
            ->getJson(route('plants.info', ['name' => $name]))
            ->assertOk()
            ->assertJsonPath('found', false);
    }
}
