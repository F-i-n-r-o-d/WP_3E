<?php

namespace Tests\Feature;

use App\Models\Crosshair;
use App\Models\SensitivitySetup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SavedItemsTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_sees_only_their_own_saved_items()
    {
        $user = User::factory()->create();
        $crosshair = Crosshair::factory()->for($user)->create();
        $setup = SensitivitySetup::factory()->for($user)->create();
        Crosshair::factory()->create();
        SensitivitySetup::factory()->create();

        $this->assertEquals([$crosshair->id], $user->crosshairs()->pluck('id')->all());
        $this->assertEquals([$setup->id], $user->sensitivitySetups()->pluck('id')->all());
    }

    public function test_crosshair_settings_come_back_with_their_types()
    {
        $crosshair = Crosshair::factory()->valorant()->create();

        $settings = $crosshair->fresh()->settings;

        $this->assertSame('#ffffff', $settings['u']);
        $this->assertSame(4, $settings['0l']);
        $this->assertSame(0.35, $settings['1a']);
        $this->assertSame('0;P;c;5;h;0;0l;4;0o;2;0a;1;0f;0;1b;0', $crosshair->fresh()->code);
    }

    public function test_sensitivity_setup_keeps_a_decimal_sensitivity_and_an_optional_target_dpi()
    {
        $setup = SensitivitySetup::factory()->create(['sens' => 1.25, 'dpi' => 800]);
        $withTarget = SensitivitySetup::factory()->withTargetDpi(1600)->create();

        $this->assertSame(1.25, $setup->fresh()->sens);
        $this->assertSame(800, $setup->fresh()->dpi);
        $this->assertNull($setup->fresh()->target_dpi);
        $this->assertSame(1600, $withTarget->fresh()->target_dpi);
    }

    public function test_deleting_an_account_deletes_its_saved_items()
    {
        $user = User::factory()->create();
        Crosshair::factory()->for($user)->count(2)->create();
        SensitivitySetup::factory()->for($user)->create();
        $otherCrosshair = Crosshair::factory()->create();

        $this->actingAs($user)
            ->delete(route('profile.destroy'), ['password' => 'password'])
            ->assertRedirect(route('home'));

        $this->assertDatabaseMissing('crosshairs', ['user_id' => $user->id]);
        $this->assertDatabaseMissing('sensitivity_setups', ['user_id' => $user->id]);
        $this->assertModelExists($otherCrosshair);
    }
}
