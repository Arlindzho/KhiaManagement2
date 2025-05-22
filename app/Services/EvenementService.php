<?php

namespace App\Services;

use App\Models\Evenement;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class EvenementService
{
    /**
     * Récupérer tous les événements avec leurs relations
     * 
     * @return Collection
     */
    public function getAllEvenements(): Collection
    {
        return Evenement::with(['club', 'membres'])->get();
    }

    /**
     * Créer un nouvel événement
     * 
     * @param Request $request
     * @return Evenement
     */
    public function createEvenement(Request $request): Evenement
    {
        try {
            $validated = $request->validate([
                'club_id' => 'required|exists:clubs,id',
                'nom' => 'required|string|max:255',
                'description' => 'nullable|string',
                'date_debut' => 'required|date',
                'date_fin' => 'required|date|after_or_equal:date_debut',
                'lieu' => 'required|string|max:255',
                'places_disponibles' => 'required|integer|min:0',
                'prix_entree' => 'required|numeric|min:0',
            ]);

            return Evenement::create($validated);
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Récupérer un événement spécifique avec ses relations
     * 
     * @param int $id
     * @return Evenement
     * @throws ModelNotFoundException
     */
    public function getEvenementById(int $id): Evenement
    {
        return Evenement::with(['club', 'membres'])->findOrFail($id);
    }

    /**
     * Mettre à jour un événement existant
     * 
     * @param Request $request
     * @param int $id
     * @return Evenement
     * @throws ModelNotFoundException
     */
    public function updateEvenement(Request $request, int $id): Evenement
    {
        try {
            $evenement = Evenement::findOrFail($id);

            $validated = $request->validate([
                'club_id' => 'sometimes|exists:clubs,id',
                'nom' => 'sometimes|string|max:255',
                'description' => 'nullable|string',
                'date_debut' => 'sometimes|date',
                'date_fin' => 'sometimes|date|after_or_equal:date_debut',
                'lieu' => 'sometimes|string|max:255',
                'places_disponibles' => 'sometimes|integer|min:0',
                'prix_entree' => 'sometimes|numeric|min:0',
            ]);

            $evenement->update($validated);
            return $evenement;
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Supprimer un événement
     * 
     * @param int $id
     * @return bool
     * @throws ModelNotFoundException
     */
    public function deleteEvenement(int $id): bool
    {
        try {
            $evenement = Evenement::findOrFail($id);
            return $evenement->delete();
        } catch (\Exception $e) {
            throw $e;
        }
    }
}