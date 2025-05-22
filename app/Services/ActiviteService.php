<?php

namespace App\Services;

use App\Models\Activite;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ActiviteService
{
    /**
     * Récupérer toutes les activités avec leur club associé
     * 
     * @return Collection
     */
    public function getAllActivites(): Collection
    {
        return Activite::with('club')->get();
    }

    /**
     * Créer une nouvelle activité
     * 
     * @param Request $request
     * @return Activite
     */
    public function createActivite(Request $request): Activite
    {
        try {
            $validated = $request->validate([
                'club_id' => 'required|exists:clubs,id',
                'nom' => 'required|string|max:255',
                'description' => 'nullable|string',
                'jour_semaine' => 'required|string|max:20',
                'heure_debut' => 'required|date_format:H:i',
                'heure_fin' => 'required|date_format:H:i|after:heure_debut',
                'lieu' => 'required|string|max:255',
                'prix_mensuel' => 'required|numeric|min:0',
            ]);

            return Activite::create($validated);
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Récupérer une activité spécifique avec son club associé
     * 
     * @param int $id
     * @return Activite
     * @throws ModelNotFoundException
     */
    public function getActiviteById(int $id): Activite
    {
        return Activite::with('club')->findOrFail($id);
    }

    /**
     * Mettre à jour une activité existante
     * 
     * @param Request $request
     * @param int $id
     * @return Activite
     * @throws ModelNotFoundException
     */
    public function updateActivite(Request $request, int $id): Activite
    {
        try {
            $activite = Activite::findOrFail($id);

            $validated = $request->validate([
                'club_id' => 'sometimes|exists:clubs,id',
                'nom' => 'sometimes|string|max:255',
                'description' => 'sometimes|nullable|string',
                'jour_semaine' => 'sometimes|string|max:20',
                'heure_debut' => 'sometimes|date_format:H:i',
                'heure_fin' => 'sometimes|date_format:H:i|after:heure_debut',
                'lieu' => 'sometimes|string|max:255',
                'prix_mensuel' => 'sometimes|numeric|min:0',
            ]);

            $activite->update($validated);
            return $activite;
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Supprimer une activité
     * 
     * @param int $id
     * @return bool
     * @throws ModelNotFoundException
     */
    public function deleteActivite(int $id): bool
    {
        try {
            $activite = Activite::findOrFail($id);
            return $activite->delete();
        } catch (\Exception $e) {
            throw $e;
        }
    }
}