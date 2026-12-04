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
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\MessageController;

// Accueil
Route::get('/', [AnimauxController::class, 'index'])->name('home');

// ===== Administration : manager seulement =====
Route::middleware(['auth', EnsureManager::class])->group(function () {
    Route::get('/administration', [AdministrationController::class, 'index'])
        ->name('admin.index');
});

// ===== Toute personne connectée =====
Route::middleware('auth')->group(function () {
    // Compte
    Route::get('/compte', [CompteController::class, 'show'])
        ->name('account.show');

    // Activités (rencontres)
    Route::get('/activites', [RencontreController::class, 'index'])
        ->name('activites.index');
    Route::get('/activites/creer', [RencontreController::class, 'create'])
        ->name('activites.create');
    Route::post('/activites', [RencontreController::class, 'store'])
        ->name('activites.store');
    Route::get('/activites/{rencontre}', [RencontreController::class, 'show'])
        ->name('activites.show');
    Route::delete('/activites/{rencontre}', [RencontreController::class, 'destroy'])
        ->name('activites.destroy');
    Route::post('/activites/{rencontre}/inscriptions', [ParticipationController::class, 'store'])
        ->name('activites.inscriptions.store');
    Route::delete('/activites/{rencontre}/inscriptions/{animal}', [ParticipationController::class, 'destroy'])
        ->name('activites.inscriptions.destroy');

    // Publications (écritures)
    Route::get('/publications/creer', [PublicationController::class, 'create'])
        ->name('publications.create');
    Route::post('/publications', [PublicationController::class, 'store'])
        ->name('publications.store');
    Route::post('/publications/{publication}/aimer', [PublicationController::class, 'aimer'])
        ->name('publications.aimer');
    Route::post('/publications/{publication}/commentaires', [PublicationController::class, 'commenter'])
        ->name('publications.commentaires.store');
    Route::delete('/publications/{publication}', [PublicationController::class, 'destroy'])
        ->name('publications.destroy');

    // Animaux : groupe et image
    Route::put('/animaux/{animal}/groupe', [AnimalGroupeController::class, 'update'])
        ->name('animaux.groupe.update');
    Route::delete('/animaux/{animal}/image', [AnimauxController::class, 'destroyImage'])
        ->name('animaux.image.destroy');

    // Messages
    Route::post('/messages/{notification}/lire', [MessageController::class, 'lire'])
        ->name('messages.lire');

    // Déconnexion
    Route::post('/deconnexion', [AuthController::class, 'logout'])
        ->name('logout');
});

// ===== Visiteurs non connectés =====
Route::middleware('guest')->group(function () {
    Route::get('/inscription', [InscriptionController::class, 'create'])
        ->name('register');
    Route::post('/inscription', [InscriptionController::class, 'store'])
        ->name('register.store');

    Route::get('/connexion', [AuthController::class, 'create'])
        ->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])
        ->middleware('throttle:6,1')
        ->name('login.store');
});

// ===== Public =====
Route::get('/publications', [PublicationController::class, 'index'])
    ->name('publications.index');
Route::get('/publications/{publication}', [PublicationController::class, 'show'])
    ->whereNumber('publication')
    ->name('publications.show');

// Application Vue (SPA)
Route::view('/app/{path?}', 'spa')
    ->where('path', '.*')
    ->name('spa');

Route::get('/recherche/animaux', RechercheAnimalController::class)
    ->name('recherche.animaux');

Route::resource('animaux', AnimauxController::class)
    ->parameters(['animaux' => 'animal'])
    ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'auth');

Route::post('/langue', function (Request $request) {
    $data = $request->validate([
        'locale' => ['required', Rule::in(['fr', 'en'])],
    ]);

    $request->session()->put('locale', $data['locale']);

    return back();
})->name('locale.update');