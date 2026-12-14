<?php

namespace Tests\Feature;

use App\Models\PlantSpot;
use App\Models\Species;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PlantSpotTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'gbif_key'        => 3117333,
            'scientific_name' => 'Bellis perennis',
            'common_name'     => 'Common daisy',
            'family'          => 'Asteraceae',
            'genus'           => 'Bellis',
            'latitude'        => 50.0343,
            'longitude'       => 15.7812,
            'photo'           => UploadedFile::fake()->image('daisy.jpg', 800, 600),
        ], $overrides);
    }

    public function test_guest_cannot_store_spot(): void
    {
        $this->postJson(route('spots.store'), $this->payload())->assertUnauthorized();
    }

    public function test_user_can_store_spot_and_it_is_listed(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('spots.store'), $this->payload())
            ->assertCreated()
            ->assertJsonPath('species.scientific_name', 'Bellis perennis');

        $this->assertDatabaseCount('plant_spots', 1);
        $this->assertDatabaseHas('species', ['gbif_key' => 3117333]);
        Storage::disk('public')->assertExists(PlantSpot::first()->photo_path);

        $this->actingAs($user)
            ->getJson(route('spots.bounds', ['south' => 49, 'north' => 51, 'west' => 15, 'east' => 16]))
            ->assertOk()
            ->assertJsonCount(1);
    }

    public function test_same_species_is_reused(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->postJson(route('spots.store'), $this->payload())->assertCreated();
        $this->actingAs($user)->postJson(route('spots.store'), $this->payload([
            'photo' => UploadedFile::fake()->image('daisy2.jpg'),
        ]))->assertCreated();

        $this->assertSame(1, Species::count());
        $this->assertSame(2, PlantSpot::count());
    }

    public function test_store_validates_input(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('spots.store'), $this->payload(['latitude' => 120, 'photo' => null]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['latitude', 'photo']);
    }

    public function test_bounds_filter_excludes_spots_outside_view(): void
    {
        $user = User::factory()->create();
        $species = Species::create(['gbif_key' => 1, 'scientific_name' => 'Rosa canina']);
        PlantSpot::create([
            'user_id' => $user->id, 'species_id' => $species->id,
            'latitude' => 10, 'longitude' => 10, 'photo_path' => 'spots/x.jpg',
        ]);

        $this->actingAs($user)
            ->getJson(route('spots.bounds', ['south' => 49, 'north' => 51, 'west' => 15, 'east' => 16]))
            ->assertOk()
            ->assertJsonCount(0);
    }
}
