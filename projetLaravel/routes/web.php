<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\AuteurController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\Gestion\CategorieController as GestionCategorieController;
use App\Http\Controllers\Gestion\LivreController as GestionLivreController;
use App\Http\Controllers\LivreController;
use Illuminate\Support\Facades\Route;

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
Route::prefix('gestion')->name('gestion.')->group(function () {
    Route::resource('livres', GestionLivreController::class);
    Route::resource('categories', GestionCategorieController::class)
        ->except(['show'])
        ->parameters(['categories' => 'categorie']);
});

// Démonstration
Route::get('/demo/hello/{nom?}', function (string $nom = 'Étudiant') {
    return view('demo.hello', ['nom' => $nom]);
})->name('demo.hello');
