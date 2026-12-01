<?php

namespace Tests\Feature\Api;

use App\Models\Reservation;
use App\Models\Terrain;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_returns_sanctum_token_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'password' => 'secret123',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'secret123',
        ]);

        $response->assertOk()
            ->assertJsonStructure(['token']);
    }

    public function test_login_returns_401_with_invalid_credentials(): void
    {
        $user = User::factory()->create([
            'password' => 'secret123',
        ]);

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertStatus(401);
    }

    public function test_can_list_paginated_reservations(): void
    {
        $user = User::factory()->create();
        $terrain = Terrain::factory()->create();

        Reservation::factory()->count(3)->create([
            'user_id' => $user->id,
            'terrain_id' => $terrain->id,
        ]);

        $response = $this->getJson('/api/reservations');

        $response->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'date_heure_debut', 'date_heure_fin', 'statut', 'terrain', 'user'],
                ],
                'links',
                'meta',
            ]);
    }

    public function test_can_show_single_reservation(): void
    {
        $reservation = Reservation::factory()->create();

        $this->getJson("/api/reservations/{$reservation->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $reservation->id);
    }

    public function test_unauthenticated_write_is_rejected_with_401(): void
    {
        $terrain = Terrain::factory()->create();

        $this->postJson('/api/reservations', [
            'terrain_id' => $terrain->id,
            'date_heure_debut' => now()->addDays(2)->toISOString(),
            'date_heure_fin' => now()->addDays(2)->addHour()->toISOString(),
        ])->assertStatus(401);
    }

    public function test_authenticated_user_can_create_update_and_delete_own_reservation(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $otherUser = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $terrain = Terrain::factory()->create();
        $token = $user->createToken('api')->plainTextToken;

        $debut = now()->addDays(3)->setTime(10, 0);
        $fin = now()->addDays(3)->setTime(11, 0);

        $createResponse = $this->withToken($token)->postJson('/api/reservations', [
            'terrain_id' => $terrain->id,
            'user_id' => $otherUser->id,
            'date_heure_debut' => $debut->toISOString(),
            'date_heure_fin' => $fin->toISOString(),
        ]);

        $createResponse->assertStatus(201)
            ->assertJsonPath('data.user.id', $user->id);

        $reservationId = $createResponse->json('data.id');

        $this->withToken($token)->putJson("/api/reservations/{$reservationId}", [
            'date_heure_debut' => $debut->addHour()->toISOString(),
            'date_heure_fin' => $fin->addHour()->toISOString(),
        ])->assertOk();

        $this->withToken($token)->deleteJson("/api/reservations/{$reservationId}")
            ->assertNoContent();

        $this->assertDatabaseMissing('reservations', ['id' => $reservationId]);
    }

    public function test_user_cannot_update_or_delete_another_users_reservation(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $otherUser = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $reservation = Reservation::factory()->create([
            'user_id' => $owner->id,
            'date_heure_debut' => now()->addDays(4)->setTime(10, 0),
            'date_heure_fin' => now()->addDays(4)->setTime(11, 0),
        ]);
        $otherToken = $otherUser->createToken('api')->plainTextToken;

        $this->withToken($otherToken)->putJson("/api/reservations/{$reservation->id}", [
            'statut' => 'annulee',
        ])->assertStatus(403);

        $this->withToken($otherToken)->deleteJson("/api/reservations/{$reservation->id}")
            ->assertStatus(403);
    }
}
