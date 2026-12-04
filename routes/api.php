<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AnimauxController;
use App\Http\Controllers\Api\SessionTokenController;


Route::apiResource('animaux', AnimauxController::class)
    ->parameters(['animaux' => 'animal'])    
    ->names('api.animaux')
    ->only(['index', 'show']);

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::apiResource('animaux', AnimauxController::class)
        ->parameters(['animaux' => 'animal'])
        ->names('api.animaux')
        ->only(['store', 'update', 'destroy']);
});

Route::post('login', [SessionTokenController::class, 'store'])
    ->middleware('throttle:6,1');

Route::post('logout', [SessionTokenController::class, 'destroy'])
    ->middleware('auth:sanctum');