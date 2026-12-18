<?php

namespace Tests\Feature;

use App\Crosshair\Games;
use App\Models\Crosshair;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SavedCrosshairsTest extends TestCase
{
    use RefreshDatabase;

    private const CS2_SAMPLE = 'CSBOp9bHebsSeuEGZdkmAoMSfAAScoDsNveuHmxqXvbUJe';

    private const VAL_SAMPLE = '0;P;c;5;h;0;0l;4;0o;2;0a;1;0f;0;1b;0';

    public function test_guests_are_sent_to_the_login()
    {
        $crosshair = Crosshair::factory()->create();

        $this->get(route('crosshairs.index'))->assertRedirect(route('login'));
        $this->get(route('crosshairs.show', $crosshair))->assertRedirect(route('login'));
        $this->post(route('crosshairs.store'), $this->payload('cs2'))->assertRedirect(route('login'));
        $this->assertDatabaseCount('crosshairs', 1);
    }

    /**
     * @return array<string, array{string, ?string}>
     */
    public static function crosshairsFromThePage(): array
    {
        return [
            'CS2 loaded from a code' => ['cs2', self::CS2_SAMPLE],
            'Valorant loaded from a code' => ['val', self::VAL_SAMPLE],
            'Overwatch 2 typed by hand' => ['ow', null],
            'custom editor' => ['custom', null],
        ];
    }

    #[DataProvider('crosshairsFromThePage')]
    public function test_a_user_saves_a_crosshair_and_keeps_editing_it(string $gameId, ?string $code)
    {
        $user = User::factory()->create();
        $game = Games::find($gameId);
        $settings = $code === null ? $game->defaults() : $game->parseCode($code);

        $response = $this->actingAs($user)->post(route('crosshairs.store'), [
            'name' => 'Můj crosshair',
            'game' => $gameId,
            'settings' => $settings,
            'code' => $code,
        ]);

        $crosshair = $user->crosshairs()->sole();
        $response->assertRedirect(route('crosshairs.show', $crosshair));
        $this->assertSame('Můj crosshair', $crosshair->name);
        $this->assertSame($gameId, $crosshair->game);
        $this->assertEquals($settings, $crosshair->settings);
        $this->assertSame($code, $crosshair->code);
    }

    public function test_an_unreadable_code_is_refused_with_the_parser_message()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('crosshairs.store'), $this->payload('cs2', code: 'CSGO-nope'));

        $response->assertSessionHasErrors(['code' => 'Tohle nevypadá jako kód z CS2. Nový kód začíná „CS“ a má 46 znaků bez pomlček, starý vypadá jako CSGO-xxxxx-xxxxx-xxxxx-xxxxx-xxxxx.']);
        $this->assertDatabaseCount('crosshairs', 0);
    }

    public function test_a_game_without_a_share_code_cannot_save_one()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('crosshairs.store'), $this->payload('ow', code: self::VAL_SAMPLE));

        $response->assertSessionHasErrors('code');
        $this->assertDatabaseCount('crosshairs', 0);
    }

    public function test_values_are_checked_with_the_rules_of_the_game()
    {
        $user = User::factory()->create();
        $payload = $this->payload('val');
        $payload['settings']['0l'] = 50;
        $payload['settings']['u'] = 'red';

        $response = $this->actingAs($user)->post(route('crosshairs.store'), $payload);

        $response->assertSessionHasErrors(['settings.0l', 'settings.u']);
        $this->assertDatabaseCount('crosshairs', 0);
    }

    public function test_a_name_and_a_known_game_are_required()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('crosshairs.store'), [
            'name' => '',
            'game' => 'apex',
            'settings' => ['color' => '#ffffff'],
        ]);

        $response->assertSessionHasErrors(['name' => 'Pole název crosshairu je povinné.', 'game']);
    }

    public function test_only_the_values_of_the_game_are_stored_and_as_numbers()
    {
        $user = User::factory()->create();
        $payload = $this->payload('cs2');
        $payload['settings']['thickness'] = '3';
        $payload['settings']['isAdmin'] = true;

        $this->actingAs($user)->post(route('crosshairs.store'), $payload)->assertSessionHasNoErrors();

        $settings = $user->crosshairs()->sole()->settings;
        $this->assertSame(3, $settings['thickness']);
        $this->assertArrayNotHasKey('isAdmin', $settings);
    }

    public function test_the_owner_opens_a_saved_crosshair_in_the_crosshair_page()
    {
        $crosshair = Crosshair::factory()->valorant()->create(['name' => 'Tečka']);

        $response = $this->actingAs($crosshair->user)->get(route('crosshairs.show', $crosshair));

        $response->assertInertia(fn (Assert $page) => $page
            ->component('crosshair')
            ->where('saved.id', $crosshair->id)
            ->where('saved.name', 'Tečka')
            ->where('saved.game', 'val')
            ->where('saved.code', self::VAL_SAMPLE)
            ->where('saved.settings.0l', 4),
        );
    }

    public function test_the_owner_renames_a_crosshair_without_changing_its_values()
    {
        $crosshair = Crosshair::factory()->valorant()->create();
        $settings = $crosshair->settings;

        $this->actingAs($crosshair->user)
            ->from(route('crosshairs.index'))
            ->patch(route('crosshairs.update', $crosshair), ['name' => 'Nový název'])
            ->assertRedirect(route('crosshairs.index'));

        $crosshair->refresh();
        $this->assertSame('Nový název', $crosshair->name);
        $this->assertSame('val', $crosshair->game);
        $this->assertEquals($settings, $crosshair->settings);
    }

    public function test_the_owner_saves_changed_values_over_a_crosshair()
    {
        $crosshair = Crosshair::factory()->valorant()->create();
        $payload = $this->payload('cs2', name: 'Teď CS2');
        $payload['settings']['length'] = 9;

        $this->actingAs($crosshair->user)
            ->patch(route('crosshairs.update', $crosshair), $payload)
            ->assertSessionHasNoErrors();

        $crosshair->refresh();
        $this->assertSame('Teď CS2', $crosshair->name);
        $this->assertSame('cs2', $crosshair->game);
        $this->assertSame(9, $crosshair->settings['length']);
        $this->assertNull($crosshair->code);
    }

    public function test_the_owner_deletes_a_crosshair()
    {
        $crosshair = Crosshair::factory()->create();

        $this->actingAs($crosshair->user)
            ->delete(route('crosshairs.destroy', $crosshair))
            ->assertRedirect(route('crosshairs.index'));

        $this->assertModelMissing($crosshair);
    }

    public function test_nobody_else_can_open_change_or_delete_a_crosshair()
    {
        $crosshair = Crosshair::factory()->create(['name' => 'Cizí']);
        $this->actingAs(User::factory()->create());

        $this->get(route('crosshairs.show', $crosshair))->assertForbidden();
        $this->patch(route('crosshairs.update', $crosshair), ['name' => 'Ukradený'])->assertForbidden();
        $this->delete(route('crosshairs.destroy', $crosshair))->assertForbidden();

        $this->assertSame('Cizí', $crosshair->fresh()->name);
    }

    public function test_the_list_shows_only_the_users_crosshairs_the_last_changed_first()
    {
        $user = User::factory()->create();
        $older = Crosshair::factory()->for($user)->create(['updated_at' => now()->subDay()]);
        $newer = Crosshair::factory()->for($user)->create();
        Crosshair::factory()->create();

        $response = $this->actingAs($user)->get(route('crosshairs.index'));

        $response->assertInertia(fn (Assert $page) => $page
            ->component('crosshairs/index')
            ->has('crosshairs', 2)
            ->where('crosshairs.0.id', $newer->id)
            ->where('crosshairs.1.id', $older->id),
        );
    }

    public function test_saving_is_limited_to_60_requests_a_minute()
    {
        $user = User::factory()->create();
        $payload = $this->payload('cs2', name: '');

        for ($i = 0; $i < 60; $i++) {
            $this->actingAs($user)->post(route('crosshairs.store'), $payload)->assertSessionHasErrors('name');
        }

        $this->actingAs($user)->post(route('crosshairs.store'), $payload)->assertTooManyRequests();
    }

    /**
     * What the crosshair page sends: the game's default values.
     *
     * @return array{name: string, game: string, settings: array<string, int|float|string>, code: ?string}
     */
    private function payload(string $gameId, string $name = 'Crosshair', ?string $code = null): array
    {
        return [
            'name' => $name,
            'game' => $gameId,
            'settings' => Games::find($gameId)->defaults(),
            'code' => $code,
        ];
    }
}
