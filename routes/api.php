<?php

declare(strict_types=1);

use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\LogoutController;
use App\Http\Controllers\Api\Auth\MeController;
use App\Http\Controllers\Api\Reservation\AvailabilityController;
use App\Http\Controllers\Api\Reservation\DeleteController;
use App\Http\Controllers\Api\Reservation\IndexController;
use App\Http\Controllers\Api\Reservation\StoreController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('/login', [LoginController::class, 'handle'])->name('login');
Route::get('/me', [MeController::class, 'handle'])->name('me');

Route::middleware('auth:api')->group(static function (): void {
    Route::delete('/logout', [LogoutController::class, 'handle'])->name('logout');

    Route::get('/reservations/availability', [AvailabilityController::class, 'handle'])->name('reservations.availability');
    Route::get('/reservations', [IndexController::class, 'handle'])->name('reservations.index');
    Route::post('/reservations', [StoreController::class, 'handle'])->name('reservations.store');
    Route::delete('/reservations/{id}', [DeleteController::class, 'handle'])->whereNumber('id')->name('reservations.delete');
});
