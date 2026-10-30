<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnimauxController;
use App\Http\Controllers\RechercheAnimalController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/recherche/animaux', RechercheAnimalController::class)
    ->name('recherche.animaux');

Route::resource('animaux', AnimauxController::class)
    ->parameters(['animaux' => 'animal']);
