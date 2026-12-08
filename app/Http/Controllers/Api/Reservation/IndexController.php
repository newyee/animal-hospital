<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Reservation;

use App\Http\Controllers\Controller;
use App\Http\Resources\Reservation\ReservationResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class IndexController extends Controller
{
    public function handle(Request $request): AnonymousResourceCollection
    {
        /** @var User $user */
        $user = $request->user();

        $reservations = $user->reservations()
            ->orderBy('reserved_date')
            ->orderBy('time_slot')
            ->get();

        return ReservationResource::collection($reservations);
    }
}
