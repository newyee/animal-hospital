<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Reservation;

use App\Enums\TimeSlot;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Reservation\AvailabilityRequest;
use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use function in_array;

final class AvailabilityController extends Controller
{
    public function handle(AvailabilityRequest $request): JsonResponse
    {
        $date = $request->validated()['date'];

        $reserved = Reservation::query()
            ->where('reserved_date', $date)
            ->pluck('time_slot')
            ->map(static fn (TimeSlot $slot) => $slot->value)
            ->all();

        $slots = collect(TimeSlot::values())
            ->map(static fn (string $slot) => [
                'time_slot' => $slot,
                'available' => ! in_array($slot, $reserved, true),
            ])
            ->all();

        return response()->json([
            'date' => $date,
            'slots' => $slots,
        ]);
    }
}
