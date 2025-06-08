<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\Utilisateur;

class AuthController extends Controller
{
    /**
     * 📝 REGISTER - Inscrire un nouvel utilisateur
     */
    public function register(Request $request): JsonResponse
    {
        Log::info('🔐 === DÉBUT REGISTRATION ===', [
            'email' => $request->email,
            'ip' => $request->ip()
        ]);

        try {
            // ✅ Validation flexible
            $validator = Validator::make($request->all(), [
                'club_id'         => 'nullable|integer|exists:clubs,id',
                'nom_utilisateur' => 'required|string|unique:utilisateurs,nom_utilisateur|max:255',
                'password'        => 'required|string|min:6', // Support password standard
                'mot_de_passe'    => 'sometimes|string|min:6', // Support mot_de_passe Laravel
                'nom'             => 'required|string|max:255',
                'prenom'          => 'required|string|max:255',
                'email'           => 'required|email|unique:utilisateurs,email|max:255',
                'role'            => 'sometimes|in:super_admin,admin_club,staff,membre',
                'est_actif'       => 'sometimes|boolean',
            ]);

            if ($validator->fails()) {
                Log::warning('❌ Erreur validation registration', ['errors' => $validator->errors()]);
                return response()->json([
                    'success' => false,
                    'message' => 'Données invalides',
                    'errors' => $validator->errors()
                ], 422);
            }

            // ✅ Récupérer le mot de passe (priorité à 'password')
            $password = $request->password ?? $request->mot_de_passe;

            // ✅ Créer l'utilisateur
            $user = Utilisateur::create([
                'club_id'         => $request->club_id,
                'nom_utilisateur' => $request->nom_utilisateur,
                'mot_de_passe'    => Hash::make($password),
                'nom'             => $request->nom,
                'prenom'          => $request->prenom,
                'email'           => $request->email,
                'role'            => $request->role ?? 'membre',
                'dernier_login'   => now(),
                'est_actif'       => $request->est_actif ?? true,
            ]);

            // ✅ Créer le token
            $token = $user->createToken('api-token')->plainTextToken;

            Log::info('✅ Registration réussie', ['user_id' => $user->id]);

            return response()->json([
                'success' => true,
                'message' => 'Inscription réussie',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'nom' => $user->nom,
                        'prenom' => $user->prenom,
                        'email' => $user->email,
                        'role' => $user->role,
                        'club_id' => $user->club_id,
                        'nom_utilisateur' => $user->nom_utilisateur,
                        'est_actif' => $user->est_actif
                    ],
                    'token' => $token,
                    'token_type' => 'Bearer'
                ]
            ], 201);

        } catch (\Exception $e) {
            Log::error('❌ ERREUR SERVEUR REGISTRATION', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur interne du serveur',
                'error' => 'server_error'
            ], 500);
        }
    }

    /**
     * 🔑 LOGIN - Authentifie un utilisateur et renvoie un token Sanctum
     */
    public function login(Request $request): JsonResponse
    {
        Log::info('🔑 === DÉBUT LOGIN ===', [
            'email' => $request->email,
            'has_password' => $request->has('password'),
            'has_mot_de_passe' => $request->has('mot_de_passe'),
            'ip' => $request->ip(),
            'user_agent' => $request->header('User-Agent')
        ]);

        try {
            // ✅ Validation flexible - accepter email/password OU email/mot_de_passe
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                // On accepte soit password soit mot_de_passe
            ]);

            if ($validator->fails()) {
                Log::warning('❌ Erreur validation login', ['errors' => $validator->errors()]);
                return response()->json([
                    'success' => false,
                    'message' => 'Email requis et doit être valide',
                    'errors' => $validator->errors()
                ], 422);
            }

            // ✅ Récupérer le mot de passe (priorité à 'password' pour React Native)
            $password = $request->password ?? $request->mot_de_passe;
            
            if (!$password) {
                Log::warning('❌ Aucun mot de passe fourni');
                return response()->json([
                    'success' => false,
                    'message' => 'Le mot de passe est requis',
                    'field_expected' => 'password ou mot_de_passe'
                ], 422);
            }

            // ✅ Rechercher l'utilisateur par email
            $user = Utilisateur::where('email', $request->email)->first();
            
            Log::info('👤 Recherche utilisateur', [
                'email' => $request->email,
                'found' => $user ? 'OUI' : 'NON',
                'user_id' => $user?->id ?? 'N/A'
            ]);

            // ✅ Vérification utilisateur et mot de passe
            if (!$user || !Hash::check($password, $user->mot_de_passe)) {
                Log::warning('❌ Échec authentification', [
                    'email' => $request->email,
                    'user_exists' => $user ? 'OUI' : 'NON',
                    'password_match' => $user ? Hash::check($password, $user->mot_de_passe) : 'N/A'
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Email ou mot de passe incorrect',
                    'error' => 'invalid_credentials'
                ], 401);
            }

            // ✅ Vérifier si l'utilisateur est actif
            if (!$user->est_actif) {
                Log::warning('❌ Compte désactivé', ['user_id' => $user->id]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Votre compte a été désactivé. Contactez l\'administration.',
                    'error' => 'account_disabled'
                ], 403);
            }

            // ✅ Supprimer les anciens tokens pour cette session
            $user->tokens()->delete();

            // ✅ Créer un nouveau token
            $token = $user->createToken('api-token')->plainTextToken;

            // ✅ Mettre à jour le dernier login
            $user->update(['dernier_login' => now()]);

            Log::info('✅ LOGIN RÉUSSI', [
                'user_id' => $user->id,
                'email' => $user->email,
                'role' => $user->role
            ]);

            // ✅ Réponse de succès avec données complètes
            return response()->json([
                'success' => true,
                'message' => 'Connexion réussie',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'nom' => $user->nom,
                        'prenom' => $user->prenom,
                        'email' => $user->email,
                        'role' => $user->role,
                        'club_id' => $user->club_id,
                        'nom_utilisateur' => $user->nom_utilisateur,
                        'est_actif' => $user->est_actif,
                        'dernier_login' => $user->dernier_login,
                        // Ajout d'un flag pour faciliter les vérifications côté client
                        'is_super_admin' => $user->role === 'super_admin',
                        'is_admin' => in_array($user->role, ['super_admin', 'admin_club']),
                        'is_staff' => in_array($user->role, ['super_admin', 'admin_club', 'staff'])
                    ],
                    'token' => $token,
                    'token_type' => 'Bearer'
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('❌ ERREUR SERVEUR LOGIN', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur interne du serveur',
                'error' => 'server_error',
                'debug' => app()->environment('local') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * 🚪 LOGOUT - Révoque le token courant
     */
    public function logout(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            
            if ($user) {
                // Supprimer le token actuel
                $request->user()->currentAccessToken()->delete();
                
                Log::info('✅ Déconnexion réussie', ['user_id' => $user->id]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Déconnexion réussie'
            ], 200);

        } catch (\Exception $e) {
            Log::error('❌ Erreur déconnexion', [
                'message' => $e->getMessage(),
                'user_id' => $request->user()?->id ?? 'N/A'
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la déconnexion'
            ], 500);
        }
    }

    /**
     * 👤 ME - Récupérer les informations de l'utilisateur connecté
     */
    public function me(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilisateur non authentifié'
                ], 401);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'nom' => $user->nom,
                        'prenom' => $user->prenom,
                        'email' => $user->email,
                        'role' => $user->role,
                        'club_id' => $user->club_id,
                        'nom_utilisateur' => $user->nom_utilisateur,
                        'est_actif' => $user->est_actif,
                        'dernier_login' => $user->dernier_login,
                        'is_super_admin' => $user->role === 'super_admin',
                        'is_admin' => in_array($user->role, ['super_admin', 'admin_club']),
                        'is_staff' => in_array($user->role, ['super_admin', 'admin_club', 'staff'])
                    ]
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('❌ Erreur récupération utilisateur', ['message' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des données utilisateur'
            ], 500);
        }
    }
}