<?php

namespace App\Services;

use App\Models\Cotisation;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class CotisationService
{
    /**
     * Récupérer toutes les cotisations avec leur membre associé
     * 
     * @return Collection
     */
    public function getAllCotisations(): Collection
    {
        return Cotisation::with('membre')->get();
    }

    /**
     * Créer une nouvelle cotisation
     * 
     * @param Request $request
     * @return Cotisation
     */
    public function createCotisation(Request $request): Cotisation
    {
        try {
            $validated = $request->validate([
                'membres_id' => 'required|exists:membres,id',
                'montant' => 'required|numeric|min:0',
                'date_paiement' => 'required|date',
                'date_debut' => 'required|date',
                'date_fin' => 'required|date|after_or_equal:date_debut',
                'statut' => 'required|string|max:50',
                'methode_paiement' => 'required|string|max:50',
                'commentaire' => 'nullable|string',
            ]);

            return Cotisation::create($validated);
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Récupérer une cotisation spécifique avec son membre associé
     * 
     * @param int $id
     * @return Cotisation
     * @throws ModelNotFoundException
     */
    public function getCotisationById(int $id): Cotisation
    {
        return Cotisation::with('membre')->findOrFail($id);
    }

    /**
     * Mettre à jour une cotisation existante
     * 
     * @param Request $request
     * @param int $id
     * @return Cotisation
     * @throws ModelNotFoundException
     */
    public function updateCotisation(Request $request, int $id): Cotisation
    {
        try {
            $cotisation = Cotisation::findOrFail($id);

            $validated = $request->validate([
                'membres_id' => 'sometimes|exists:membres,id',
                'montant' => 'sometimes|numeric|min:0',
                'date_paiement' => 'sometimes|date',
                'date_debut' => 'sometimes|date',
                'date_fin' => 'sometimes|date|after_or_equal:date_debut',
                'statut' => 'sometimes|string|max:50',
                'methode_paiement' => 'sometimes|string|max:50',
                'commentaire' => 'nullable|string',
            ]);

            $cotisation->update($validated);
            return $cotisation;
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Supprimer une cotisation
     * 
     * @param int $id
     * @return bool
     * @throws ModelNotFoundException
     */
    public function deleteCotisation(int $id): bool
    {
        try {
            $cotisation = Cotisation::findOrFail($id);
            return $cotisation->delete();
        } catch (\Exception $e) {
            throw $e;
        }
    }
}