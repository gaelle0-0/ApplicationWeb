<?php

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnimauxController;
use App\Http\Controllers\RechercheAnimalController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompteController;
use App\Http\Middleware\EnsureManager;
use App\Http\Controllers\AdministrationController;
use App\Http\Controllers\AnimalGroupeController;
use App\Http\Controllers\RencontreController;
use App\Http\Controllers\ParticipationController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', EnsureManager::class])->group(function () {
    Route::get('/administration', [AdministrationController::class, 'index'])
        ->name('admin.index');

    // Pour les rencontre(activité)
    Route::get('/activites', [RencontreController::class, 'index'])
        ->name('activites.index');
    Route::get('/activites/creer', [RencontreController::class, 'create'])
        ->name('activites.create');
    Route::post('/activites', [RencontreController::class, 'store'])
        ->name('activites.store');
    Route::post('/activites/{rencontre}/inscriptions', [ParticipationController::class, 'store'])
        ->name('activites.inscriptions.store');
    Route::delete('/activites/{rencontre}', [RencontreController::class, 'destroy'])
        ->name('activites.destroy');
    Route::get('/activites/{rencontre}', [RencontreController::class, 'show'])
        ->name('activites.show');
});

//Pour le compte
Route::get('/', [AnimauxController::class, 'index'])->name('home');

Route::get('/compte', [CompteController::class, 'show'])
    ->middleware('auth')->name('account.show');


//Pour l inscription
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
    ->parameters(['animaux' => 'animal'])
    ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'auth');

// Pour la langue de l application
Route::post('/langue', function (Request $request) {
    $data = $request->validate([
        'locale' => ['required', Rule::in(['fr', 'en'])],
    ]);

    $request->session()->put('locale', $data['locale']);

    return back();
})->name('locale.update');

// Pour ajouter à un groupe
Route::put('/animaux/{animal}/groupe', [AnimalGroupeController::class, 'update'])
    ->name('animaux.groupe.update');

