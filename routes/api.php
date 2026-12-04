<?php

use App\Http\Controllers\Api\AnimauxController;
use App\Http\Controllers\Api\SessionTokenController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Connexion et déconnexion par jeton
Route::post('login', [SessionTokenController::class, 'store'])
    ->middleware('throttle:6,1');

Route::post('logout', [SessionTokenController::class, 'destroy'])
    ->middleware('auth:sanctum');

// Lectures publiques (limitées contre les abus)
Route::apiResource('animaux', AnimauxController::class)
    ->parameters(['animaux' => 'animal'])
    ->names('api.animaux')
    ->only(['index', 'show'])
    ->middleware('throttle:60,1');

// Écritures protégées par un jeton
Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::apiResource('animaux', AnimauxController::class)
        ->parameters(['animaux' => 'animal'])
        ->names('api.animaux')
        ->only(['store', 'update', 'destroy']);
});

Route::get('/me', function (Request $request) {
    return response()->json([
        'user' => [
            'name' => $request->user()->name,
        ],
    ]);
})->middleware('auth:sanctum');