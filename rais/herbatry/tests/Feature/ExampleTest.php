<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_authenticated_user_is_redirected_to_map(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/')->assertRedirect(route('dashboard'));
    }

    public function test_map_requires_login_and_renders_for_user(): void
    {
        $this->get('/map')->assertRedirect(route('login'));

        $user = User::factory()->create();

        $this->actingAs($user)->get('/map')->assertOk()->assertSee('HerbGo');
    }
}
