<?php

declare(strict_types=1);

namespace Tests\Feature\Api\Reservation;

use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Tests\TestCase;

final class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_reservation_for_the_authenticated_user(): void
    {
        $user = User::factory()->create();
        $date = now()->addDay()->format('Y-m-d');

        $response = $this->actingAs($user, 'api')
            ->postJson('/api/v1/reservations', [
                'reserved_date' => $date,
                'time_slot' => '10:00',
            ]);

        $response->assertStatus(Response::HTTP_CREATED)
            ->assertJson([
                'reserved_date' => $date,
                'time_slot' => '10:00',
            ]);

        $this->assertDatabaseHas('reservations', [
            'user_id' => $user->id,
            'reserved_date' => $date,
            'time_slot' => '10:00',
        ]);
    }

    public function test_it_rejects_a_slot_that_is_already_taken(): void
    {
        $date = now()->addDay()->format('Y-m-d');
        Reservation::factory()->create([
            'reserved_date' => $date,
            'time_slot' => '10:00',
        ]);

        $response = $this->actingAs(User::factory()->create(), 'api')
            ->postJson('/api/v1/reservations', [
                'reserved_date' => $date,
                'time_slot' => '10:00',
            ]);

        $response->assertStatus(Response::HTTP_BAD_REQUEST)
            ->assertJsonStructure(['errors' => ['time_slot']]);

        $this->assertSame(1, Reservation::query()->count());
    }

    public function test_it_rejects_a_past_date(): void
    {
        $response = $this->actingAs(User::factory()->create(), 'api')
            ->postJson('/api/v1/reservations', [
                'reserved_date' => now()->subDay()->format('Y-m-d'),
                'time_slot' => '10:00',
            ]);

        $response->assertStatus(Response::HTTP_BAD_REQUEST)
            ->assertJsonStructure(['errors' => ['reserved_date']]);

        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_it_rejects_an_unknown_time_slot(): void
    {
        $response = $this->actingAs(User::factory()->create(), 'api')
            ->postJson('/api/v1/reservations', [
                'reserved_date' => now()->addDay()->format('Y-m-d'),
                'time_slot' => '23:00',
            ]);

        $response->assertStatus(Response::HTTP_BAD_REQUEST)
            ->assertJsonStructure(['errors' => ['time_slot']]);
    }

    public function test_it_rejects_an_unauthenticated_request(): void
    {
        $response = $this->postJson('/api/v1/reservations', [
            'reserved_date' => now()->addDay()->format('Y-m-d'),
            'time_slot' => '10:00',
        ]);

        $response->assertStatus(Response::HTTP_UNAUTHORIZED);
    }
}
