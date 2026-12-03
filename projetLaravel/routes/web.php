<?php

use App\Http\Controllers\TableauDeBordController;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\AuteurController;
use App\Http\Controllers\Auth\ConnexionController;
use App\Http\Controllers\Auth\InscriptionController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\Gestion\CategorieController as GestionCategorieController;
use App\Http\Controllers\Gestion\LivreController as GestionLivreController;
use App\Http\Controllers\LivreController;
use Illuminate\Support\Facades\Route;

Route::get('/connexion', [ConnexionController::class, 'create'])
    ->middleware('guest')
    ->name('login');
Route::post('/connexion', [ConnexionController::class, 'store'])
    ->middleware(['guest', 'throttle:5,1'])
    ->name('login.store');
Route::post('/deconnexion', [ConnexionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/inscription', [InscriptionController::class, 'create'])
    ->middleware('guest')
    ->name('register');
Route::post('/inscription', [InscriptionController::class, 'store'])
    ->middleware(['guest', 'throttle:5,1'])
    ->name('register.store');

// Accueil
Route::get('/', [AccueilController::class, 'index'])->name('home');

// Page statique
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');

// Catalogue public
Route::get('/livres', [LivreController::class, 'index'])
    ->name('livres.index');

Route::get('/categories', [CategorieController::class, 'index'])
    ->name('categories.index');

Route::get('/categories/{slug}', [CategorieController::class, 'show'])
    ->name('categories.show');

Route::get('/auteurs/{auteur}', [AuteurController::class, 'show'])
    ->whereNumber('auteur')
    ->name('auteurs.show');

Route::get('/livre/{livre}', [LivreController::class, 'show'])
    ->whereNumber('livre')
    ->name('livres.show');

// Recherche
Route::get('/recherche', [LivreController::class, 'search'])
    ->name('livres.search');

// Gestion des livres
Route::prefix('gestion')->name('gestion.')
    ->middleware(['auth', 'role:bibliothecaire,admin'])
    ->group(function () {
    Route::resource('livres', GestionLivreController::class);
    Route::resource('categories', GestionCategorieController::class)
        ->except(['show'])
        ->parameters(['categories' => 'categorie']);
    });

// Démonstration
Route::get('/demo/hello/{nom?}', function (string $nom = 'Étudiant') {
    return view('demo.hello', ['nom' => $nom]);
})->name('demo.hello');

Route::get('/nouveautes', [LivreController::class, 'nouveautes'])
    ->name('nouveautes');

Route::get('/tableau-de-bord', [TableauDeBordController::class, 'index'])
    ->name('tableau-de-bord');

Route::view('/about', 'about')->name('about');

Route::get('/tableau-de-bord', [TableauDeBordController::class, 'index'])
    ->name('tableau-de-bord');
