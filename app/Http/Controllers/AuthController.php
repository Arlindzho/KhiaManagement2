<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\Utilisateur;

class AuthController extends Controller
{
    /**
     * Inscrire un nouvel utilisateur et renvoyer un token Sanctum.
     */
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'club_id'         => 'nullable|integer|exists:clubs,id',
            'nom_utilisateur' => 'required|string|unique:utilisateurs,nom_utilisateur',
            'mot_de_passe'    => 'required|string|min:8',
            'nom'             => 'required|string',
            'prenom'          => 'required|string',
            'email'           => 'required|email|unique:utilisateurs,email',
            'role'            => 'required|in:super_admin,admin_club,staff',
            'est_actif'       => 'required|boolean',
        ]);

        $user = Utilisateur::create([
            'club_id'         => $data['club_id'] ?? null,
            'nom_utilisateur' => $data['nom_utilisateur'],
            'mot_de_passe'    => Hash::make($data['mot_de_passe']),
            'nom'             => $data['nom'],
            'prenom'          => $data['prenom'],
            'email'           => $data['email'],
            'role'            => $data['role'],
            'dernier_login'   => now(),
            'est_actif'       => $data['est_actif'],
        ]);

        $token = $user->createToken('API Token')->plainTextToken;

        return response()->json([
            'user'  => $user,
            'token' => $token,
        ], 201);
    }

    /**
     * 🔑 LOGIN - Authentifie un utilisateur et renvoie un token Sanctum.
     */
    public function login(Request $request): JsonResponse
    {
        // 🚨 LOG POUR DEBUG
        Log::info('🔑 === DÉBUT LOGIN CONTROLLER ===', [
            'email' => $request->email,
            'has_password' => $request->has('password'),
            'has_mot_de_passe' => $request->has('mot_de_passe'),
            'all_fields' => array_keys($request->all())
        ]);

        try {
            // ✅ VALIDATION - accepter les deux formats de mot de passe
            $request->validate([
                'email' => 'required|email',
                // Accepter soit 'password' soit 'mot_de_passe'
            ]);

            // ✅ Récupérer le mot de passe (soit 'password' soit 'mot_de_passe')
            $password = $request->password ?? $request->mot_de_passe;
            
            if (!$password) {
                Log::warning('❌ Aucun mot de passe fourni');
                return response()->json([
                    'success' => false,
                    'message' => 'Le mot de passe est requis',
                    'field_expected' => 'password ou mot_de_passe'
                ], 422);
            }

            // ✅ Rechercher l'utilisateur
            $user = Utilisateur::where('email', $request->email)->first();
            
            Log::info('👤 Utilisateur trouvé ?', [
                'found' => $user ? 'OUI' : 'NON',
                'user_id' => $user?->id ?? 'N/A'
            ]);

            // ✅ Vérification de l'utilisateur et du mot de passe
            if (!$user || !Hash::check($password, $user->mot_de_passe)) {
                Log::warning('❌ Échec authentification', [
                    'email' => $request->email,
                    'user_exists' => $user ? 'OUI' : 'NON',
                    'password_correct' => $user ? Hash::check($password, $user->mot_de_passe) : 'N/A'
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
                    'message' => 'Compte désactivé',
                    'error' => 'account_disabled'
                ], 403);
            }

            // ✅ Supprimer les anciens tokens
            $user->tokens()->delete();

            // ✅ Créer le token
            $token = $user->createToken('api-token')->plainTextToken;

            // ✅ Mettre à jour le dernier login
            $user->update(['dernier_login' => now()]);

            Log::info('✅ Connexion réussie', [
                'user_id' => $user->id,
                'email' => $user->email,
                'role' => $user->role
            ]);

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
                        'dernier_login' => $user->dernier_login
                    ],
                    'token' => $token,
                    'token_type' => 'Bearer'
                ]
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('❌ Erreur validation', ['errors' => $e->errors()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $e->errors()
            ], 422);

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
     * 🚪 LOGOUT - Révoque le token courant pour déconnecter l'utilisateur.
     */
    public function logout(Request $request): JsonResponse
    {
        try {
            $request->user()->currentAccessToken()->delete();

            Log::info('✅ Déconnexion réussie', ['user_id' => $request->user()->id]);

            return response()->json([
                'success' => true,
                'message' => 'Déconnexion réussie'
            ], 200);

        } catch (\Exception $e) {
            Log::error('❌ Erreur déconnexion', ['message' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la déconnexion'
            ], 500);
        }
    }
}