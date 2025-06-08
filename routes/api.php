<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActiviteController;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\CotisationController;
use App\Http\Controllers\EvenementController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\MembreController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UtilisateurController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Ce fichier contient les routes de l'API. Si tu veux retourner du HTML
| au lieu de JSON, tu peux le faire ici, mais garde à l'esprit que c'est
| plutôt réservé aux routes `web.php` normalement.
|
*/

Route::middleware('api')->group(function () {

    // Routes pour les activités
    Route::get('/activites', [ActiviteController::class, 'index']);
    Route::post('/activites', [ActiviteController::class, 'store']);
    Route::get('/activites/{id}', [ActiviteController::class, 'show']);
    Route::put('/activites/{id}', [ActiviteController::class, 'update']);
    Route::delete('/activites/{id}', [ActiviteController::class, 'destroy']);

    // Routes pour les clubs
    Route::get('/clubs', [ClubController::class, 'index']);
    Route::post('/clubs', [ClubController::class, 'store']);
    Route::get('/clubs/{id}', [ClubController::class, 'show']);
    Route::put('/clubs/{id}', [ClubController::class, 'update']);
    Route::delete('/clubs/{id}', [ClubController::class, 'destroy']);

    // Routes pour les cotisations
    Route::get('/cotisations', [CotisationController::class, 'index']);
    Route::post('/cotisations', [CotisationController::class, 'store']);
    Route::get('/cotisations/{id}', [CotisationController::class, 'show']);
    Route::put('/cotisations/{id}', [CotisationController::class, 'update']);
    Route::delete('/cotisations/{id}', [CotisationController::class, 'destroy']);

    // Routes pour les événements
    Route::get('/evenements', [EvenementController::class, 'index']);
    Route::post('/evenements', [EvenementController::class, 'store']);
    Route::get('/evenements/{id}', [EvenementController::class, 'show']);
    Route::put('/evenements/{id}', [EvenementController::class, 'update']);
    Route::delete('/evenements/{id}', [EvenementController::class, 'destroy']);

    // Routes pour les logs
    Route::get('/logs', [LogController::class, 'index']);
    Route::post('/logs', [LogController::class, 'store']);
    Route::get('/logs/{id}', [LogController::class, 'show']);
    Route::delete('/logs/{id}', [LogController::class, 'destroy']);

    // Routes pour les membres
    Route::get('/membres', [MembreController::class, 'index']);
    Route::post('/membres', [MembreController::class, 'store']);
    Route::get('/membres/{id}', [MembreController::class, 'show']);
    Route::put('/membres/{id}', [MembreController::class, 'update']);
    Route::delete('/membres/{id}', [MembreController::class, 'destroy']);

    // Routes pour les utilisateurs
    Route::get('/utilisateurs', [UtilisateurController::class, 'index']);
    Route::post('/utilisateurs', [UtilisateurController::class, 'store']);
    Route::get('/utilisateurs/{id}', [UtilisateurController::class, 'show']);
    Route::put('/utilisateurs/{id}', [UtilisateurController::class, 'update']);
    Route::delete('/utilisateurs/{id}', [UtilisateurController::class, 'destroy']);

    // Routes pour les users Laravel (authentification)
    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::put('/users/{id}', [UserController::class, 'update']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);

});
