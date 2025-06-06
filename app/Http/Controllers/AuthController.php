<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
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
     * Authentifie un utilisateur et renvoie un token Sanctum.
     */
    /**
     * Authentifie un utilisateur et renvoie un token Sanctum.
     */
    public function login(Request $request): JsonResponse
    {
        // ✅ Correction des champs de validation
        $request->validate([
            'email'        => 'required|email',
            'mot_de_passe' => 'required|string',
        ]);

        $user = Utilisateur::where('email', $request->email)->first();

        // ✅ Vérification de l'utilisateur et du mot de passe
        if (!$user || !Hash::check($request->mot_de_passe, $user->mot_de_passe)) {
            return response()->json([
                'message' => 'Identifiants invalides'
            ], 401);
        }

        // ✅ Vérifier si l'utilisateur est actif
        if (!$user->est_actif) {
            return response()->json([
                'message' => 'Compte désactivé'
            ], 403);
        }

        // ✅ Créer le token
        $token = $user->createToken('api-token')->plainTextToken;

        // ✅ Mettre à jour le dernier login
        $user->update(['dernier_login' => now()]);

        return response()->json([
            'user'  => $user,
            'token' => $token,
            'message' => 'Connexion réussie'
        ], 200);
    }

    /**
     * Révoque le token courant pour déconnecter l’utilisateur.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnecté'
        ], 200);
    }
}
