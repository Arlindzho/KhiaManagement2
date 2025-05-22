<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use App\Services\UtilisateurService;
use Illuminate\Http\Request;
use App\Http\Resources\UtilisateurResource;
use App\Http\Resources\UtilisateurCollection;

class UtilisateurController extends Controller
{
    protected $utilisateurService;

    /**
     * Constructeur du contrôleur
     * 
     * @param UtilisateurService $utilisateurService
     */
    public function __construct(UtilisateurService $utilisateurService)
    {
        $this->utilisateurService = $utilisateurService;
    }

    /**
     * Afficher une liste des utilisateurs.
     */
    public function index()
    {
        $utilisateurs = $this->utilisateurService->getAllUtilisateurs();
        return view('utilisateurs.index', compact('utilisateurs'));
    }

    /**
     * API pour récupérer la liste des utilisateurs.
     */
    public function list()
    {
        $utilisateurs = $this->utilisateurService->getAllUtilisateurs();
        return new UtilisateurCollection($utilisateurs);
    }

    /**
     * Afficher le formulaire de création d'un nouvel utilisateur.
     */
    public function create()
    {
        return view('utilisateurs.create');
    }

    /**
     * Enregistrer un nouvel utilisateur dans la base de données.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'club_id' => 'required|exists:clubs,id',
            'nom_utilisateur' => 'required|string|max:255|unique:utilisateurs',
            'mot_de_passe' => 'required|string|min:8',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:utilisateurs',
            'role' => 'required|string|max:50',
            'dernier_login' => 'nullable|date',
            'est_actif' => 'boolean',
        ]);
        
        try {
            $utilisateur = $this->utilisateurService->createUtilisateur($validated);
            
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Utilisateur créé avec succès',
                    'utilisateur' => new UtilisateurResource($utilisateur)
                ], 201);
            }
            
            return redirect()->route('utilisateurs.index')
                ->with('success', 'Utilisateur créé avec succès.');
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Erreur lors de la création de l\'utilisateur',
                    'error' => $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', 'Erreur lors de la création de l\'utilisateur: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Afficher les détails d'un utilisateur spécifique.
     */
    public function show(int $id)
    {
        $utilisateur = $this->utilisateurService->getUtilisateurById($id);
        return view('utilisateurs.show', compact('utilisateur'));
    }

    /**
     * API pour récupérer un utilisateur spécifique.
     */
    public function get(int $id)
    {
        $utilisateur = $this->utilisateurService->getUtilisateurById($id);
        return new UtilisateurResource($utilisateur);
    }

    /**
     * Afficher le formulaire d'édition d'un utilisateur.
     */
    public function edit(int $id)
    {
        $utilisateur = $this->utilisateurService->getUtilisateurById($id);
        return view('utilisateurs.edit', compact('utilisateur'));
    }

    /**
     * Mettre à jour un utilisateur spécifique dans la base de données.
     */
    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'club_id' => 'sometimes|required|exists:clubs,id',
            'nom_utilisateur' => 'sometimes|required|string|max:255|unique:utilisateurs,nom_utilisateur,' . $id,
            'mot_de_passe' => 'sometimes|nullable|string|min:8',
            'nom' => 'sometimes|required|string|max:255',
            'prenom' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:utilisateurs,email,' . $id,
            'role' => 'sometimes|required|string|max:50',
            'dernier_login' => 'nullable|date',
            'est_actif' => 'boolean',
        ]);
        
        try {
            $utilisateur = $this->utilisateurService->updateUtilisateur($id, $validated);
            
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Utilisateur mis à jour avec succès',
                    'utilisateur' => new UtilisateurResource($utilisateur)
                ]);
            }
            
            return redirect()->route('utilisateurs.index')
                ->with('success', 'Utilisateur mis à jour avec succès.');
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Erreur lors de la mise à jour de l\'utilisateur',
                    'error' => $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour de l\'utilisateur: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Supprimer un utilisateur spécifique de la base de données.
     */
    public function destroy(int $id)
    {
        try {
            $this->utilisateurService->deleteUtilisateur($id);
            
            if (request()->wantsJson()) {
                return response()->json(['message' => 'Utilisateur supprimé avec succès']);
            }
            
            return redirect()->route('utilisateurs.index')
                ->with('success', 'Utilisateur supprimé avec succès.');
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return response()->json([
                    'message' => 'Erreur lors de la suppression de l\'utilisateur',
                    'error' => $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression de l\'utilisateur: ' . $e->getMessage());
        }
    }

    /**
     * Changer le statut (actif/inactif) d'un utilisateur
     */
    public function changeStatus(Request $request, int $id)
    {
        $validated = $request->validate([
            'est_actif' => 'required|boolean',
        ]);
        
        try {
            $utilisateur = $this->utilisateurService->setStatus($id, $validated['est_actif']);
            
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Statut de l\'utilisateur modifié avec succès',
                    'utilisateur' => new UtilisateurResource($utilisateur)
                ]);
            }
            
            $status = $validated['est_actif'] ? 'activé' : 'désactivé';
            return redirect()->back()
                ->with('success', 'Utilisateur ' . $status . ' avec succès.');
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Erreur lors du changement de statut',
                    'error' => $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', 'Erreur lors du changement de statut: ' . $e->getMessage());
        }
    }

    /**
     * Rechercher des utilisateurs
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $utilisateurs = $this->utilisateurService->searchUtilisateurs($query);
        
        if ($request->wantsJson()) {
            return new UtilisateurCollection($utilisateurs);
        }
        
        return view('utilisateurs.index', compact('utilisateurs', 'query'));
    }
}