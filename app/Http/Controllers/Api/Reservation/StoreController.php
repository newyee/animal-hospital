<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Reservation;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Reservation\StoreRequest;
use App\Http\Resources\Reservation\ReservationResource;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;

final class StoreController extends Controller
{
    public function handle(StoreRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        try {
            $reservation = $user->reservations()->create($request->validated());
        } catch (UniqueConstraintViolationException) {
            return response()->json([
                'errors' => ['time_slot' => __('validation.unique', ['attribute' => 'time slot'])],
            ], JsonResponse::HTTP_BAD_REQUEST);
        }

        return (new ReservationResource($reservation))
            ->response()
            ->setStatusCode(JsonResponse::HTTP_CREATED);
    }
}
