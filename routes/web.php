<?php

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnimauxController;
use App\Http\Controllers\RechercheAnimalController;
use App\Http\Controllers\InscriptionController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/inscription', [InscriptionController::class, 'create'])
    ->middleware('guest')->name('register');

Route::post('/inscription', [InscriptionController::class, 'store'])
    ->middleware('guest')->name('register.store');

Route::get('/recherche/animaux', RechercheAnimalController::class)
    ->name('recherche.animaux');

Route::delete('/animaux/{animal}/image', [AnimauxController::class, 'destroyImage'])
    ->name('animaux.image.destroy');

Route::resource('animaux', AnimauxController::class)
    ->parameters(['animaux' => 'animal']);

Route::post('/langue', function (Request $request) {
    $data = $request->validate([
        'locale' => ['required', Rule::in(['fr', 'en'])],
    ]);

    $request->session()->put('locale', $data['locale']);

    return back();
})->name('locale.update');