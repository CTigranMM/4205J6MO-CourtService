<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\TerrainController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');

Route::get('/me', function (Request $request) {
    $user = $request->user();

    return response()->json([
        'user' => [
            'name' => $user->name,
            'is_admin' => in_array($user->role, [\App\Models\User::ROLE_MANAGER, 'admin'], true),
        ],
    ]);
})->middleware('auth:sanctum');

Route::middleware('throttle:api')->group(function () {
    Route::get('/terrains', [TerrainController::class, 'index']);
    Route::get('/reservations', [ReservationController::class, 'index']);
    Route::get('/reservations/{reservation}', [ReservationController::class, 'show']);
});

Route::middleware(['auth:sanctum', 'throttle:api-writes'])->group(function () {
    Route::patch('/terrains/{terrain}/maintenance', [TerrainController::class, 'toggleMaintenance']);
    Route::post('/reservations', [ReservationController::class, 'store']);
    Route::put('/reservations/{reservation}', [ReservationController::class, 'update']);
    Route::delete('/reservations/{reservation}', [ReservationController::class, 'destroy']);
});
