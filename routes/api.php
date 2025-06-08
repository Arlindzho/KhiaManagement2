<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActiviteController;
use App\Http\Controllers\Api\ClubController;
use App\Http\Controllers\CotisationController;
use App\Http\Controllers\EvenementController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\MembreController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ✅ ROUTE DE TEST SIMPLE
Route::get('/test', function () {
    return response()->json([
        'message' => 'API Laravel fonctionne!',
        'timestamp' => now()
    ]);
});

// ✅ ROUTE PING
Route::get('/ping', function () {
    return response()->json([
        'message' => 'API Laravel fonctionne!',
        'timestamp' => now(),
        'version' => '1.0'
    ]);
});

// ✅ ROUTES D'AUTHENTIFICATION PUBLIQUES (TRÈS IMPORTANT!)
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

// ✅ ROUTES PROTÉGÉES
Route::middleware('auth:sanctum')->group(function () {
    
    // Routes d'authentification après login
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });
    
    // Route utilisateur courant
    Route::get('/user', [AuthController::class, 'me']);

    // Routes pour les activités
    Route::apiResource('activites', ActiviteController::class);
    Route::post('/activites/{activiteId}/membres/{membreId}', [ActiviteController::class, 'inscrireMembre']);
    Route::delete('/activites/{activiteId}/membres/{membreId}', [ActiviteController::class, 'desinscrireMembre']);

    // Routes pour les clubs
    Route::apiResource('clubs', ClubController::class);

    // Routes pour les cotisations
    Route::apiResource('cotisations', CotisationController::class);

    // Routes pour les événements
    Route::apiResource('evenements', EvenementController::class);

    // Routes pour les logs
    Route::get('/logs', [LogController::class, 'list']);
    Route::post('/logs', [LogController::class, 'store']);
    Route::get('/logs/{id}', [LogController::class, 'get']);
    Route::delete('/logs/{id}', [LogController::class, 'destroy']);

    // Routes pour les membres
    Route::apiResource('membres', MembreController::class);
    Route::get('/membres/search', [MembreController::class, 'search']);
    Route::post('/membres/filter', [MembreController::class, 'filter']);
    Route::patch('/membres/{id}/status', [MembreController::class, 'updateStatus']);
    Route::get('/membres/export', [MembreController::class, 'export']);

    // Routes pour les utilisateurs
    Route::get('/utilisateurs', [UtilisateurController::class, 'list']);
    Route::post('/utilisateurs', [UtilisateurController::class, 'store']);
    Route::get('/utilisateurs/{id}', [UtilisateurController::class, 'get']);
    Route::put('/utilisateurs/{id}', [UtilisateurController::class, 'update']);
    Route::delete('/utilisateurs/{id}', [UtilisateurController::class, 'destroy']);
    Route::patch('/utilisateurs/{id}/status', [UtilisateurController::class, 'changeStatus']);
    Route::get('/utilisateurs/search', [UtilisateurController::class, 'search']);
});

// Route de fallback
Route::fallback(function () {
    return response()->json([
        'success' => false,
        'message' => 'Endpoint non trouvé',
        'error' => 'not_found'
    ], 404);
});