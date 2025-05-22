<?php

namespace App\Services;

use App\Models\Membre;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class MembreService
{
    /**
     * Récupérer tous les membres avec leurs relations
     * 
     * @return Collection
     */
    public function getAllMembres(): Collection
    {
        return Membre::with('club', 'cotisations', 'evenements')->get();
    }

    /**
     * Créer un nouveau membre
     * 
     * @param Request $request
     * @return Membre
     */
    public function createMembre(Request $request): Membre
    {
        try {
            $validated = $request->validate([
                'club_id' => 'required|exists:clubs,id',
                'nom' => 'required|string|max:255',
                'prenom' => 'required|string|max:255',
                'date_naissance' => 'required|date',
                'adresse' => 'required|string',
                'code_postal' => 'required|string|max:10',
                'ville' => 'required|string',
                'pays' => 'required|string',
                'telephone' => 'required|string',
                'email' => 'required|email|unique:membres',
                'date_inscription' => 'required|date',
            ]);

            return Membre::create($validated);
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Récupérer un membre spécifique avec ses relations
     * 
     * @param int $id
     * @return Membre
     * @throws ModelNotFoundException
     */
    public function getMembreById(int $id): Membre
    {
        return Membre::with('club', 'cotisations', 'evenements')->findOrFail($id);
    }

    /**
     * Mettre à jour un membre existant
     * 
     * @param Request $request
     * @param int $id
     * @return Membre
     * @throws ModelNotFoundException
     */
    public function updateMembre(Request $request, int $id): Membre
    {
        try {
            $membre = Membre::findOrFail($id);

            $validated = $request->validate([
                'club_id' => 'sometimes|exists:clubs,id',
                'nom' => 'sometimes|string|max:255',
                'prenom' => 'sometimes|string|max:255',
                'date_naissance' => 'sometimes|date',
                'adresse' => 'sometimes|string',
                'code_postal' => 'sometimes|string|max:10',
                'ville' => 'sometimes|string',
                'pays' => 'sometimes|string',
                'telephone' => 'sometimes|string',
                'email' => 'sometimes|email|unique:membres,email,' . $membre->id,
                'date_inscription' => 'sometimes|date',
            ]);

            $membre->update($validated);
            return $membre;
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Supprimer un membre
     * 
     * @param int $id
     * @return bool
     * @throws ModelNotFoundException
     */
    public function deleteMembre(int $id): bool
    {
        try {
            $membre = Membre::findOrFail($id);
            return $membre->delete();
        } catch (\Exception $e) {
            throw $e;
        }
    }
}