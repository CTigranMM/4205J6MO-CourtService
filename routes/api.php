<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ReservationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');

Route::get('/me', function (Request $request) {
    $user = $request->user();

    return response()->json([
        'user' => [
            'name' => $user->name,
        ],
    ]);
})->middleware('auth:sanctum');

Route::middleware('throttle:api')->group(function () {
    Route::get('/reservations', [ReservationController::class, 'index']);
    Route::get('/reservations/{reservation}', [ReservationController::class, 'show']);
});

Route::middleware(['auth:sanctum', 'throttle:api-writes'])->group(function () {
    Route::post('/reservations', [ReservationController::class, 'store']);
    Route::put('/reservations/{reservation}', [ReservationController::class, 'update']);
    Route::delete('/reservations/{reservation}', [ReservationController::class, 'destroy']);
});
