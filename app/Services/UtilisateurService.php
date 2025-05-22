<?php

namespace App\Services;

use App\Models\Utilisateur;
use App\Services\LogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UtilisateurService
{
    protected $logService;

    /**
     * Constructeur du service utilisateur
     * 
     * @param LogService $logService
     */
    public function __construct(LogService $logService)
    {
        $this->logService = $logService;
    }

    /**
     * Récupérer tous les utilisateurs avec pagination
     *
     * @param int $perPage
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getAllUtilisateurs(int $perPage = 10)
    {
        return Utilisateur::with('club')
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Récupérer un utilisateur spécifique
     *
     * @param int $id
     * @return Utilisateur
     */
    public function getUtilisateurById(int $id)
    {
        return Utilisateur::with(['club', 'logs'])->findOrFail($id);
    }

    /**
     * Créer un nouvel utilisateur
     *
     * @param array $data
     * @return Utilisateur
     */
    public function createUtilisateur(array $data)
    {
        try {
            DB::beginTransaction();
            
            // Hashage du mot de passe
            if (isset($data['mot_de_passe'])) {
                $data['mot_de_passe'] = Hash::make($data['mot_de_passe']);
            }
            
            // Définir est_actif à true par défaut si non spécifié
            if (!isset($data['est_actif'])) {
                $data['est_actif'] = true;
            }
            
            $utilisateur = Utilisateur::create($data);
            
            // Journalisation de la création
            $this->logService->logAction(
                'création',
                "Création de l'utilisateur {$utilisateur->nom} {$utilisateur->prenom}"
            );
            
            DB::commit();
            return $utilisateur;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Mettre à jour un utilisateur existant
     *
     * @param int $id
     * @param array $data
     * @return Utilisateur
     */
    public function updateUtilisateur(int $id, array $data)
    {
        try {
            DB::beginTransaction();
            
            $utilisateur = Utilisateur::findOrFail($id);
            
            // Hashage du mot de passe seulement s'il est présent et non vide
            if (isset($data['mot_de_passe']) && !empty($data['mot_de_passe'])) {
                $data['mot_de_passe'] = Hash::make($data['mot_de_passe']);
            } else {
                unset($data['mot_de_passe']);
            }
            
            $utilisateur->update($data);
            
            // Journalisation de la mise à jour
            $this->logService->logAction(
                'mise à jour',
                "Mise à jour de l'utilisateur {$utilisateur->nom} {$utilisateur->prenom}"
            );
            
            DB::commit();
            return $utilisateur;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Supprimer un utilisateur
     *
     * @param int $id
     * @return bool
     */
    public function deleteUtilisateur(int $id)
    {
        try {
            DB::beginTransaction();
            
            $utilisateur = Utilisateur::findOrFail($id);
            $nomComplet = "{$utilisateur->nom} {$utilisateur->prenom}";
            
            $result = $utilisateur->delete();
            
            // Journalisation de la suppression
            $this->logService->logAction(
                'suppression',
                "Suppression de l'utilisateur {$nomComplet}"
            );
            
            DB::commit();
            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Activer ou désactiver un utilisateur
     *
     * @param int $id
     * @param bool $status
     * @return Utilisateur
     */
    public function setStatus(int $id, bool $status)
    {
        try {
            DB::beginTransaction();
            
            $utilisateur = Utilisateur::findOrFail($id);
            $utilisateur->est_actif = $status;
            $utilisateur->save();
            
            $action = $status ? 'activation' : 'désactivation';
            
            // Journalisation du changement de statut
            $this->logService->logAction(
                $action,
                "{$action} de l'utilisateur {$utilisateur->nom} {$utilisateur->prenom}"
            );
            
            DB::commit();
            return $utilisateur;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Enregistrer la connexion d'un utilisateur
     *
     * @param int $id
     * @return Utilisateur
     */
    public function logLogin(int $id)
    {
        try {
            DB::beginTransaction();
            
            $utilisateur = Utilisateur::findOrFail($id);
            $utilisateur->dernier_login = now();
            $utilisateur->save();
            
            // Journalisation de la connexion
            $this->logService->logAction(
                'connexion',
                "Connexion de l'utilisateur {$utilisateur->nom} {$utilisateur->prenom}",
                $id
            );
            
            DB::commit();
            return $utilisateur;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Rechercher des utilisateurs par nom ou email
     *
     * @param string $query
     * @param int $perPage
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function searchUtilisateurs(string $query, int $perPage = 10)
    {
        return Utilisateur::where('nom', 'like', "%{$query}%")
            ->orWhere('prenom', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->orWhere('nom_utilisateur', 'like', "%{$query}%")
            ->with('club')
            ->paginate($perPage);
    }
}