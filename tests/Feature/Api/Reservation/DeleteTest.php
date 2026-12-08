<?php

declare(strict_types=1);

namespace Tests\Feature\Api\Reservation;

use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Tests\TestCase;

final class DeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_deletes_a_reservation_owned_by_the_authenticated_user(): void
    {
        $user = User::factory()->create();
        $reservation = Reservation::factory()->for($user)->create();

        $response = $this->actingAs($user, 'api')
            ->deleteJson("/api/v1/reservations/{$reservation->id}");

        $response->assertStatus(Response::HTTP_NO_CONTENT);
        $this->assertDatabaseMissing('reservations', ['id' => $reservation->id]);
    }

    public function test_it_does_not_delete_a_reservation_owned_by_another_user(): void
    {
        $reservation = Reservation::factory()->create();

        $response = $this->actingAs(User::factory()->create(), 'api')
            ->deleteJson("/api/v1/reservations/{$reservation->id}");

        $response->assertStatus(Response::HTTP_NOT_FOUND);
        $this->assertDatabaseHas('reservations', ['id' => $reservation->id]);
    }

    public function test_it_rejects_an_unauthenticated_request(): void
    {
        $reservation = Reservation::factory()->create();

        $this->deleteJson("/api/v1/reservations/{$reservation->id}")
            ->assertStatus(Response::HTTP_UNAUTHORIZED);

        $this->assertDatabaseHas('reservations', ['id' => $reservation->id]);
    }
}
