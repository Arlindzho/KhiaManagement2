<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\ClubController;
use App\Http\Controllers\MembreController;
use App\Http\Controllers\ActiviteController;
use App\Http\Controllers\CotisationController;
use App\Http\Controllers\EvenementController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\UtilisateurController;

// PUBLIC ROUTES
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Gestion des requêtes OPTIONS pour CORS
Route::options('/{any}', function() {
    return response('', 200)
        ->header('Access-Control-Allow-Origin', '*')
        ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
        ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With, X-XSRF-TOKEN');
})->where('any', '.*');

Route::post('/login', 'AuthController@login');

// Ajoutez un endpoint de test
Route::get('/ping', function () {
    return response()->json(['message' => 'API connectée avec succès!', 'timestamp' => now()]);
});

Route::get('/ping', function () {
    return response()->json(['message' => 'API connectée avec succès!', 'timestamp' => now()]);
});

// PROTECTED ROUTES
Route::middleware('auth:sanctum')->group(function () {
    // User info and logout
    Route::get('user', fn(Request $r) => $r->user());
    Route::post('logout', [AuthController::class, 'logout']);

    // API Resources - using apiResource to define RESTful routes
    Route::apiResource('clubs', ClubController::class);
    Route::apiResource('membres', MembreController::class);
    Route::apiResource('activites', ActiviteController::class);
    Route::apiResource('cotisations', CotisationController::class);
    Route::apiResource('evenements', EvenementController::class);
    Route::apiResource('logs', LogController::class);
    Route::apiResource('utilisateurs', UtilisateurController::class);

    // Routes pour gérer les inscriptions des membres aux activités
    Route::post('activites/{activite}/membres/{membre}', [ActiviteController::class, 'inscrireMembre']);
    Route::delete('activites/{activite}/membres/{membre}', [ActiviteController::class, 'desinscrireMembre']);

    // Custom user routes
    Route::get('utilisateurs/search', [UtilisateurController::class, 'search']);
    Route::patch('utilisateurs/{id}/status', [UtilisateurController::class, 'changeStatus']);
    Route::post('utilisateurs/{id}/login', [UtilisateurController::class, 'logLogin']);
    Route::get('utilisateurs/{id}/logs', [LogController::class, 'getLogsByUser']);
});