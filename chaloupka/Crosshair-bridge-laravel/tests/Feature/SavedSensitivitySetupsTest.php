<?php

namespace Tests\Feature;

use App\Models\SensitivitySetup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SavedSensitivitySetupsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_the_login()
    {
        $setup = SensitivitySetup::factory()->create();

        $this->get(route('sensitivity-setups.index'))->assertRedirect(route('login'));
        $this->get(route('sensitivity-setups.show', $setup))->assertRedirect(route('login'));
        $this->post(route('sensitivity-setups.store'), $this->payload())->assertRedirect(route('login'));
        $this->assertDatabaseCount('sensitivity_setups', 1);
    }

    public function test_a_user_saves_a_setup_and_keeps_editing_it()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('sensitivity-setups.store'), $this->payload(targetDpi: 1600));

        $setup = $user->sensitivitySetups()->sole();
        $response->assertRedirect(route('sensitivity-setups.show', $setup));
        $this->assertSame('Hlavní myš', $setup->name);
        $this->assertSame('val', $setup->source_game);
        $this->assertSame(0.314, $setup->sens);
        $this->assertSame(800, $setup->dpi);
        $this->assertSame(1600, $setup->target_dpi);
    }

    public function test_values_outside_the_page_limits_are_refused()
    {
        $user = User::factory()->create();
        $payload = [...$this->payload(), 'source_game' => 'pubg', 'sens' => 0, 'dpi' => 40000, 'target_dpi' => 10];

        $response = $this->actingAs($user)->post(route('sensitivity-setups.store'), $payload);

        $response->assertSessionHasErrors(['source_game', 'sens', 'dpi', 'target_dpi']);
        $this->assertDatabaseCount('sensitivity_setups', 0);
    }

    public function test_a_name_is_required()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('sensitivity-setups.store'), [...$this->payload(), 'name' => '']);

        $response->assertSessionHasErrors(['name' => 'Pole název nastavení je povinné.']);
    }

    public function test_the_owner_opens_a_saved_setup_in_the_sensitivity_page()
    {
        $setup = SensitivitySetup::factory()->withTargetDpi(1600)->create(['name' => 'Nová myš', 'source_game' => 'cs2', 'sens' => 1.5]);

        $response = $this->actingAs($setup->user)->get(route('sensitivity-setups.show', $setup));

        $response->assertInertia(fn (Assert $page) => $page
            ->component('sensitivity')
            ->where('saved.id', $setup->id)
            ->where('saved.name', 'Nová myš')
            ->where('saved.source_game', 'cs2')
            ->where('saved.sens', 1.5)
            ->where('saved.target_dpi', 1600),
        );
    }

    public function test_the_owner_renames_a_setup_without_changing_its_values()
    {
        $setup = SensitivitySetup::factory()->withTargetDpi(1600)->create(['sens' => 2.5]);

        $this->actingAs($setup->user)
            ->from(route('sensitivity-setups.index'))
            ->patch(route('sensitivity-setups.update', $setup), ['name' => 'Nový název'])
            ->assertRedirect(route('sensitivity-setups.index'));

        $setup->refresh();
        $this->assertSame('Nový název', $setup->name);
        $this->assertSame(2.5, $setup->sens);
        $this->assertSame(1600, $setup->target_dpi);
    }

    public function test_saving_changes_without_a_new_dpi_clears_the_old_one()
    {
        $setup = SensitivitySetup::factory()->withTargetDpi(1600)->create();
        $payload = $this->payload();
        unset($payload['target_dpi']);

        $this->actingAs($setup->user)
            ->patch(route('sensitivity-setups.update', $setup), $payload)
            ->assertSessionHasNoErrors();

        $setup->refresh();
        $this->assertSame('val', $setup->source_game);
        $this->assertSame(0.314, $setup->sens);
        $this->assertNull($setup->target_dpi);
    }

    public function test_the_owner_deletes_a_setup()
    {
        $setup = SensitivitySetup::factory()->create();

        $this->actingAs($setup->user)
            ->delete(route('sensitivity-setups.destroy', $setup))
            ->assertRedirect(route('sensitivity-setups.index'));

        $this->assertModelMissing($setup);
    }

    public function test_nobody_else_can_open_change_or_delete_a_setup()
    {
        $setup = SensitivitySetup::factory()->create(['name' => 'Cizí']);
        $this->actingAs(User::factory()->create());

        $this->get(route('sensitivity-setups.show', $setup))->assertForbidden();
        $this->patch(route('sensitivity-setups.update', $setup), ['name' => 'Ukradený'])->assertForbidden();
        $this->delete(route('sensitivity-setups.destroy', $setup))->assertForbidden();

        $this->assertSame('Cizí', $setup->fresh()->name);
    }

    public function test_the_list_shows_only_the_users_setups_the_last_changed_first()
    {
        $user = User::factory()->create();
        $older = SensitivitySetup::factory()->for($user)->create(['updated_at' => now()->subDay()]);
        $newer = SensitivitySetup::factory()->for($user)->create();
        SensitivitySetup::factory()->create();

        $response = $this->actingAs($user)->get(route('sensitivity-setups.index'));

        $response->assertInertia(fn (Assert $page) => $page
            ->component('sensitivity-setups/index')
            ->has('setups', 2)
            ->where('setups.0.id', $newer->id)
            ->where('setups.1.id', $older->id),
        );
    }

    public function test_saving_is_limited_to_60_requests_a_minute()
    {
        $user = User::factory()->create();
        $payload = [...$this->payload(), 'name' => ''];

        for ($i = 0; $i < 60; $i++) {
            $this->actingAs($user)->post(route('sensitivity-setups.store'), $payload)->assertSessionHasErrors('name');
        }

        $this->actingAs($user)->post(route('sensitivity-setups.store'), $payload)->assertTooManyRequests();
    }

    /**
     * What the sensitivity page sends.
     *
     * @return array{name: string, source_game: string, sens: float, dpi: int, target_dpi: ?int}
     */
    private function payload(?int $targetDpi = null): array
    {
        return [
            'name' => 'Hlavní myš',
            'source_game' => 'val',
            'sens' => 0.314,
            'dpi' => 800,
            'target_dpi' => $targetDpi,
        ];
    }
}
