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

// ✅ GESTION CORS POUR TOUTES LES ROUTES OPTIONS
Route::options('{any}', function() {
    return response('', 200)
        ->header('Access-Control-Allow-Origin', '*')
        ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS, PATCH')
        ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With, X-XSRF-TOKEN, ngrok-skip-browser-warning')
        ->header('Access-Control-Max-Age', '86400');
})->where('any', '.*');

// ✅ ROUTES PUBLIQUES (Authentification) - NETTOYÉES
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']); // /api/auth/login
});

// ✅ ROUTE DE TEST DE CONNEXION
Route::get('ping', function () {
    return response()->json([
        'message' => 'API KhiaManagement connectée avec succès!', 
        'timestamp' => now(),
        'status' => 'success',
        'version' => '1.0.0'
    ]);
});

// ❌ SUPPRIMÉ LA ROUTE DUPLIQUÉE
// Route::post('auth/login', [AuthController::class, 'login']); // SUPPRIMÉE

// ✅ ROUTES PROTÉGÉES PAR AUTHENTIFICATION
Route::middleware('auth:sanctum')->group(function () {
    
    // ✅ INFORMATIONS UTILISATEUR & DÉCONNEXION
    Route::get('user', function (Request $request) {
        return response()->json([
            'user' => $request->user(),
            'permissions' => $request->user()->getAllPermissions() ?? [],
            'roles' => $request->user()->getRoleNames() ?? []
        ]);
    });
    Route::post('logout', [AuthController::class, 'logout']);

    // ✅ ROUTES UTILISATEURS PERSONNALISÉES (avant apiResource)
    Route::prefix('utilisateurs')->group(function () {
        Route::get('search', [UtilisateurController::class, 'search']);
        Route::patch('{id}/status', [UtilisateurController::class, 'changeStatus']);
        Route::post('{id}/login', [UtilisateurController::class, 'logLogin']);
        Route::get('{id}/logs', [LogController::class, 'getLogsByUser']);
    });

    // ✅ ROUTES ACTIVITÉS PERSONNALISÉES (avant apiResource)
    Route::prefix('activites')->group(function () {
        Route::post('{activite}/membres/{membre}', [ActiviteController::class, 'inscrireMembre']);
        Route::delete('{activite}/membres/{membre}', [ActiviteController::class, 'desinscrireMembre']);
        Route::get('{activite}/membres', [ActiviteController::class, 'getMembres']);
        Route::get('{activite}/inscriptions', [ActiviteController::class, 'getInscriptions']);
    });

    // ✅ ROUTES MEMBRES PERSONNALISÉES
    Route::prefix('membres')->group(function () {
        Route::get('{membre}/activites', [MembreController::class, 'getActivites']);
        Route::get('{membre}/cotisations', [MembreController::class, 'getCotisations']);
        Route::patch('{membre}/status', [MembreController::class, 'updateStatus']);
    });

    // ✅ ROUTES COTISATIONS PERSONNALISÉES
    Route::prefix('cotisations')->group(function () {
        Route::get('en-retard', [CotisationController::class, 'getEnRetard']);
        Route::post('{cotisation}/payer', [CotisationController::class, 'marquerPayee']);
        Route::get('rapport/{annee}', [CotisationController::class, 'getRapportAnnuel']);
    });

    // ✅ ROUTES ÉVÉNEMENTS PERSONNALISÉES
    Route::prefix('evenements')->group(function () {
        Route::get('a-venir', [EvenementController::class, 'getAVenir']);
        Route::post('{evenement}/participants/{membre}', [EvenementController::class, 'ajouterParticipant']);
        Route::delete('{evenement}/participants/{membre}', [EvenementController::class, 'retirerParticipant']);
    });

    // ✅ API RESOURCES - ROUTES RESTFUL PROTÉGÉES
    Route::apiResource('clubs', ClubController::class);
    Route::apiResource('membres', MembreController::class);
    Route::apiResource('activites', ActiviteController::class);
    Route::apiResource('cotisations', CotisationController::class);
    Route::apiResource('evenements', EvenementController::class);
    Route::apiResource('logs', LogController::class);
    Route::apiResource('utilisateurs', UtilisateurController::class);

    // ✅ ROUTES DASHBOARD & STATISTIQUES
    Route::prefix('dashboard')->group(function () {
        Route::get('stats', function () {
            // Calculer les vraies statistiques depuis la base de données
            $totalMembres = \App\Models\Membre::count();
            $activitesCeMois = \App\Models\Activite::whereMonth('created_at', now()->month)->count();
            $cotisationsEnAttente = \App\Models\Cotisation::where('statut', 'en_attente')->count();
            
            return response()->json([
                'total_membres' => $totalMembres,
                'activites_ce_mois' => $activitesCeMois,
                'cotisations_en_attente' => $cotisationsEnAttente,
                'evenements_a_venir' => \App\Models\Evenement::where('date_debut', '>', now())->count()
            ]);
        });
        
        Route::get('activites-populaires', [ActiviteController::class, 'getPopulaires']);
        Route::get('revenus-mensuels', [CotisationController::class, 'getRevenusMensuels']);
    });

    // ✅ ROUTES D'EXPORT & RAPPORTS
    Route::prefix('export')->group(function () {
        Route::get('membres', [MembreController::class, 'export']);
        Route::get('activites', [ActiviteController::class, 'export']);
        Route::get('cotisations/{annee}', [CotisationController::class, 'exportAnnuel']);
    });
});

// ✅ ROUTE CATCH-ALL POUR LES ERREURS 404
Route::fallback(function () {
    return response()->json([
        'error' => 'Route non trouvée',
        'message' => 'L\'endpoint demandé n\'existe pas',
        'suggestion' => 'Vérifiez l\'URL et la méthode HTTP utilisée',
        'documentation' => url('/api/ping')
    ], 404);
});