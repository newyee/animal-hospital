<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Reservation;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class DeleteController extends Controller
{
    public function handle(Request $request): Response
    {
        /** @var User $user */
        $user = $request->user();

        // Read by name: the api/{version} prefix makes {id} the second route parameter,
        // so positional injection would hand this method the version instead.
        $user->reservations()->findOrFail($request->route('id'))->delete();

        return response()->noContent();
    }
}
