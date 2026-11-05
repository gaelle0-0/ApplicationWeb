<?php

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnimauxController;
use App\Http\Controllers\RechercheAnimalController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});


//Pour l inscfription
Route::get('/inscription', [InscriptionController::class, 'create'])
    ->middleware('guest')->name('register');

Route::post('/inscription', [InscriptionController::class, 'store'])
    ->middleware('guest')->name('register.store');


// Pour la connexion et deconnexion
Route::get('/connexion', [AuthController::class, 'create'])
    ->middleware('guest')->name('login');

Route::post('/connexion', [AuthController::class, 'login'])
    ->middleware(['guest', 'throttle:6,1'])->name('login.store');

Route::post('/deconnexion', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');


// Recherche d animaux
Route::get('/recherche/animaux', RechercheAnimalController::class)
    ->name('recherche.animaux');


// Image de profil animal
Route::delete('/animaux/{animal}/image', [AnimauxController::class, 'destroyImage'])
    ->name('animaux.image.destroy');


// Resource controller pour les animaux
Route::resource('animaux', AnimauxController::class)
    ->parameters(['animaux' => 'animal']);


// Pour la langue de l application
Route::post('/langue', function (Request $request) {
    $data = $request->validate([
        'locale' => ['required', Rule::in(['fr', 'en'])],
    ]);

    $request->session()->put('locale', $data['locale']);

    return back();
})->name('locale.update');