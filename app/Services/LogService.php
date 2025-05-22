<?php

namespace App\Services;

use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class LogService
{
    /**
     * Récupérer tous les logs avec pagination
     *
     * @param int $perPage
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getAllLogs(int $perPage = 10)
    {
        return Log::with('utilisateur')
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Récupérer un log spécifique
     *
     * @param int $id
     * @return Log
     */
    public function getLogById(int $id)
    {
        return Log::with('utilisateur')->findOrFail($id);
    }

    /**
     * Créer un nouveau log
     *
     * @param Request $request
     * @return Log
     */
    public function createLog(array $data)
    {
        try {
            DB::beginTransaction();
            
            // Si date_creation n'est pas fournie, on utilise la date actuelle
            if (!isset($data['date_creation'])) {
                $data['date_creation'] = now();
            }
            
            $log = Log::create($data);
            
            DB::commit();
            return $log;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Mettre à jour un log existant
     *
     * @param int $id
     * @param array $data
     * @return Log
     */
    public function updateLog(int $id, array $data)
    {
        try {
            DB::beginTransaction();
            
            $log = Log::findOrFail($id);
            $log->update($data);
            
            DB::commit();
            return $log;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Supprimer un log
     *
     * @param int $id
     * @return bool
     */
    public function deleteLog(int $id)
    {
        try {
            DB::beginTransaction();
            
            $log = Log::findOrFail($id);
            $result = $log->delete();
            
            DB::commit();
            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Enregistrer une action dans les logs
     *
     * @param string $action
     * @param string $description
     * @param int|null $utilisateurId
     * @return Log
     */
    public function logAction(string $action, string $description, int $utilisateurId = null)
    {
        // Si l'utilisateur n'est pas spécifié, on utilise l'utilisateur connecté
        if (is_null($utilisateurId) && Auth::check()) {
            $utilisateurId = Auth::id();
        }
        
        return $this->createLog([
            'utilisateur_id' => $utilisateurId,
            'action' => $action,
            'description' => $description,
            'date_creation' => now()
        ]);
    }

    /**
     * Récupérer les logs d'un utilisateur spécifique
     *
     * @param int $utilisateurId
     * @param int $perPage
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getLogsByUser(int $utilisateurId, int $perPage = 10)
    {
        return Log::where('utilisateur_id', $utilisateurId)
            ->latest()
            ->paginate($perPage);
    }
}