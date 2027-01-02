<?php

namespace Tests\Feature;

use App\Models\Drink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DrinkTest extends TestCase
{
    use RefreshDatabase;

    private array $drink = ['name' => 'Espresso', 'type' => 'Káva', 'rating' => 4, 'tasted_at' => '2026-12-24'];

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/drinks')->assertRedirect('/login');
    }

    public function test_user_can_register_add_and_filter_drinks(): void
    {
        $this->post('/register', ['name' => 'Jan', 'email' => 'jan@example.com', 'password' => 'tajneheslo', 'password_confirmation' => 'tajneheslo'])
            ->assertRedirect('/drinks');
        $this->post('/drinks', $this->drink)->assertRedirect('/drinks');
        $this->get('/drinks?type=Káva')->assertOk()->assertSee('Espresso');
        $this->get('/drinks?rating=5')->assertDontSee('Espresso');
    }

    public function test_user_cannot_edit_someone_elses_drink(): void
    {
        $drink = Drink::create($this->drink + ['user_id' => User::factory()->create()->id]);

        $this->actingAs(User::factory()->create())->get("/drinks/{$drink->id}/edit")->assertForbidden();
    }
}
