<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BodyMetricsTest extends TestCase
{
    use RefreshDatabase;

    public function test_body_weight_and_height_can_be_saved(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'body_weight' => '82.5',
                'height' => '183',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('82.5', $user->body_weight);
        $this->assertSame(183, $user->height);
    }

    public function test_body_metrics_are_optional(): void
    {
        $user = User::factory()->create(['body_weight' => 80, 'height' => 180]);

        $this->actingAs($user)
            ->patch('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'body_weight' => '',
                'height' => '',
            ])
            ->assertSessionHasNoErrors();

        $user->refresh();

        $this->assertNull($user->body_weight);
        $this->assertNull($user->height);
    }

    public function test_body_metrics_must_be_in_valid_range(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from('/profile')
            ->patch('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'body_weight' => '-5',
                'height' => '999',
            ])
            ->assertSessionHasErrors(['body_weight', 'height'])
            ->assertRedirect('/profile');
    }
}
