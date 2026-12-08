<?php

declare(strict_types=1);

namespace Tests\Feature\Api\Reservation;

use App\Enums\TimeSlot;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Tests\TestCase;
use function count;

final class AvailabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_flags_booked_slots_as_unavailable(): void
    {
        $date = now()->addDay()->format('Y-m-d');
        Reservation::factory()->create([
            'reserved_date' => $date,
            'time_slot' => '10:00',
        ]);

        $response = $this->actingAs(User::factory()->create(), 'api')
            ->getJson("/api/v1/reservations/availability?date={$date}");

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('date', $date)
            ->assertJsonCount(count(TimeSlot::cases()), 'slots')
            ->assertJsonPath('slots.0.time_slot', '09:00')
            ->assertJsonPath('slots.0.available', true)
            ->assertJsonPath('slots.1.time_slot', '10:00')
            ->assertJsonPath('slots.1.available', false);
    }

    public function test_it_ignores_reservations_on_other_dates(): void
    {
        Reservation::factory()->create([
            'reserved_date' => now()->addWeek()->format('Y-m-d'),
            'time_slot' => '10:00',
        ]);
        $date = now()->addDay()->format('Y-m-d');

        $response = $this->actingAs(User::factory()->create(), 'api')
            ->getJson("/api/v1/reservations/availability?date={$date}");

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('slots.1.available', true);
    }

    public function test_it_rejects_a_malformed_date(): void
    {
        $this->actingAs(User::factory()->create(), 'api')
            ->getJson('/api/v1/reservations/availability?date=2026-13-99')
            ->assertStatus(Response::HTTP_BAD_REQUEST)
            ->assertJsonStructure(['errors' => ['date']]);
    }

    public function test_it_rejects_an_unauthenticated_request(): void
    {
        $this->getJson('/api/v1/reservations/availability?date=' . now()->addDay()->format('Y-m-d'))
            ->assertStatus(Response::HTTP_UNAUTHORIZED);
    }
}
