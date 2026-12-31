<?php

namespace Tests\Feature;

use App\Models\Discovery;
use App\Models\PlantSpot;
use App\Models\Species;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Support\FakeImage;
use Tests\TestCase;

class DiscoveryTest extends TestCase
{
    use RefreshDatabase;

    private const LAT = 50.0343;
    private const LNG = 15.7812;

    private function spotOf(User $owner): PlantSpot
    {
        Storage::fake('public');
        $species = Species::firstOrCreate(['gbif_key' => 1], ['scientific_name' => 'Bellis perennis']);
        $path = FakeImage::png('spot.png')->store('spots', 'public');

        return PlantSpot::create([
            'user_id' => $owner->id, 'species_id' => $species->id,
            'latitude' => self::LAT, 'longitude' => self::LNG, 'photo_path' => $path,
        ]);
    }

    private function logPayload(array $overrides = []): array
    {
        return array_merge([
            'photo'     => FakeImage::png('mine.png'),
            'comment'   => 'Kvetla u lavičky',
            'latitude'  => self::LAT,
            'longitude' => self::LNG,
            'accuracy'  => 8,
        ], $overrides);
    }

    public function test_other_user_can_log_plant_when_standing_next_to_it(): void
    {
        $owner = User::factory()->create();
        $visitor = User::factory()->create();
        $spot = $this->spotOf($owner);

        $this->actingAs($visitor)
            ->postJson(route('discoveries.store', $spot), $this->logPayload())
            ->assertCreated()
            ->assertJsonPath('logs_count', 1)
            ->assertJsonPath('logged_by_me', true)
            ->assertJsonPath('is_owner', false);

        $this->assertDatabaseHas('discoveries', ['user_id' => $visitor->id, 'plant_spot_id' => $spot->id]);
    }

    public function test_cannot_log_plant_from_far_away(): void
    {
        $owner = User::factory()->create();
        $visitor = User::factory()->create();
        $spot = $this->spotOf($owner);

        // ~1,1 km severně od rostliny
        $this->actingAs($visitor)
            ->postJson(route('discoveries.store', $spot), $this->logPayload(['latitude' => self::LAT + 0.01]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['location']);

        $this->assertDatabaseCount('discoveries', 0);
    }

    public function test_cannot_log_with_weak_gps_or_without_position(): void
    {
        $owner = User::factory()->create();
        $visitor = User::factory()->create();
        $spot = $this->spotOf($owner);

        $this->actingAs($visitor)
            ->postJson(route('discoveries.store', $spot), $this->logPayload(['accuracy' => 500]))
            ->assertUnprocessable()->assertJsonValidationErrors(['accuracy']);

        $this->actingAs($visitor)
            ->postJson(route('discoveries.store', $spot), $this->logPayload(['latitude' => null, 'longitude' => null]))
            ->assertUnprocessable()->assertJsonValidationErrors(['latitude', 'longitude']);
    }

    public function test_owner_cannot_log_own_plant_and_cannot_log_twice(): void
    {
        $owner = User::factory()->create();
        $visitor = User::factory()->create();
        $spot = $this->spotOf($owner);

        $this->actingAs($owner)
            ->postJson(route('discoveries.store', $spot), $this->logPayload())
            ->assertUnprocessable();

        $this->actingAs($visitor)->postJson(route('discoveries.store', $spot), $this->logPayload())->assertCreated();
        $this->actingAs($visitor)
            ->postJson(route('discoveries.store', $spot), $this->logPayload(['photo' => FakeImage::png('again.png')]))
            ->assertUnprocessable();

        $this->assertDatabaseCount('discoveries', 1);
    }

    public function test_found_plants_lists_only_my_logs(): void
    {
        $owner = User::factory()->create();
        $visitor = User::factory()->create();
        $other = User::factory()->create();
        $spot = $this->spotOf($owner);

        $this->actingAs($visitor)->postJson(route('discoveries.store', $spot), $this->logPayload())->assertCreated();
        $this->actingAs($other)->postJson(route('discoveries.store', $spot), $this->logPayload(['photo' => FakeImage::png('o.png')]))->assertCreated();

        $this->actingAs($visitor)
            ->getJson(route('discoveries.index'))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.comment', 'Kvetla u lavičky')
            ->assertJsonPath('0.spot.logs_count', 2);

        $this->actingAs($owner)->getJson(route('discoveries.index'))->assertOk()->assertJsonCount(0);
    }

    public function test_map_data_flags_ownership_and_my_logs(): void
    {
        $owner = User::factory()->create();
        $visitor = User::factory()->create();
        $spot = $this->spotOf($owner);
        Discovery::create(['user_id' => $visitor->id, 'plant_spot_id' => $spot->id, 'photo_path' => 'discoveries/x.jpg']);

        $this->actingAs($owner)->getJson(route('spots.bounds'))
            ->assertJsonPath('0.is_owner', true)->assertJsonPath('0.logs_count', 1)->assertJsonPath('0.logged_by_me', false);

        $this->actingAs($visitor)->getJson(route('spots.bounds'))
            ->assertJsonPath('0.is_owner', false)->assertJsonPath('0.logged_by_me', true);
    }

    public function test_only_owner_can_delete_plant_and_files_are_removed(): void
    {
        $owner = User::factory()->create();
        $visitor = User::factory()->create();
        $spot = $this->spotOf($owner);
        $logPath = FakeImage::png('log.png')->store('discoveries', 'public');
        Discovery::create(['user_id' => $visitor->id, 'plant_spot_id' => $spot->id, 'photo_path' => $logPath]);

        $this->actingAs($visitor)->deleteJson(route('spots.destroy', $spot))->assertForbidden();
        $this->assertDatabaseCount('plant_spots', 1);

        $this->actingAs($owner)->deleteJson(route('spots.destroy', $spot))->assertOk();

        $this->assertDatabaseCount('plant_spots', 0);
        $this->assertDatabaseCount('discoveries', 0);
        Storage::disk('public')->assertMissing($spot->photo_path);
        Storage::disk('public')->assertMissing($logPath);
    }
}
