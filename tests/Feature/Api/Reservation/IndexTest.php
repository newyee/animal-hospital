<?php

declare(strict_types=1);

namespace Tests\Feature\Api\Reservation;

use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Tests\TestCase;

final class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_only_the_reservations_of_the_authenticated_user(): void
    {
        $user = User::factory()->create();
        Reservation::factory()->for($user)->create([
            'reserved_date' => now()->addDay()->format('Y-m-d'),
            'time_slot' => '10:00',
        ]);
        Reservation::factory()->create([
            'reserved_date' => now()->addDay()->format('Y-m-d'),
            'time_slot' => '11:00',
        ]);

        $response = $this->actingAs($user, 'api')->getJson('/api/v1/reservations');

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(1)
            ->assertJsonPath('0.time_slot', '10:00');
    }

    public function test_it_orders_reservations_by_date_then_slot(): void
    {
        $user = User::factory()->create();
        $tomorrow = now()->addDay()->format('Y-m-d');
        $nextWeek = now()->addWeek()->format('Y-m-d');

        Reservation::factory()->for($user)->create([
            'reserved_date' => $nextWeek,
            'time_slot' => '09:00',
        ]);
        Reservation::factory()->for($user)->create([
            'reserved_date' => $tomorrow,
            'time_slot' => '15:00',
        ]);
        Reservation::factory()->for($user)->create([
            'reserved_date' => $tomorrow,
            'time_slot' => '09:00',
        ]);

        $response = $this->actingAs($user, 'api')->getJson('/api/v1/reservations');

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('0.reserved_date', $tomorrow)
            ->assertJsonPath('0.time_slot', '09:00')
            ->assertJsonPath('1.reserved_date', $tomorrow)
            ->assertJsonPath('1.time_slot', '15:00')
            ->assertJsonPath('2.reserved_date', $nextWeek);
    }

    public function test_it_rejects_an_unauthenticated_request(): void
    {
        $this->getJson('/api/v1/reservations')->assertStatus(Response::HTTP_UNAUTHORIZED);
    }
}
