<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ToolPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_see_the_crosshair_converter_on_the_home_page()
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page->component('crosshair'));
    }

    public function test_guests_can_open_the_sensitivity_converter()
    {
        $response = $this->get(route('sensitivity'));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page->component('sensitivity'));
    }

    public function test_logged_in_users_can_open_both_tools()
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('home'))->assertOk();
        $this->get(route('sensitivity'))->assertOk();
    }
}
