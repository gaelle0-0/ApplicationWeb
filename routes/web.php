<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnimauxController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('animaux', AnimauxController::class)
    ->parameters(['animaux' => 'animal']);
