<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpaVueTest extends TestCase
{
    use RefreshDatabase;

    public function test_spa_shell_loads_on_root_and_nested_routes_after_refresh(): void
    {
        $this->withoutVite();

        $this->get('/app')
            ->assertOk()
            ->assertViewIs('spa')
            ->assertSee('<div id="app"></div>', false);

        $this->get('/app/reservations/42')
            ->assertOk()
            ->assertViewIs('spa')
            ->assertSee('<div id="app"></div>', false);
    }

    public function test_api_me_returns_401_when_unauthenticated_and_only_user_name_when_authenticated(): void
    {
        $this->getJson('/api/me')->assertStatus(401);

        $user = User::factory()->create(['name' => 'Alice Martin']);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/me');

        $response->assertOk()
            ->assertExactJson([
                'user' => [
                    'name' => 'Alice Martin',
                    'is_admin' => false,
                ],
            ]);
    }
}
