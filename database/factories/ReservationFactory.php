<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\TimeSlot;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reservation>
 */
final class ReservationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'reserved_date' => fake()->unique()->dateTimeBetween('+1 day', '+2 months')->format('Y-m-d'),
            'time_slot' => fake()->randomElement(TimeSlot::cases()),
        ];
    }
}
