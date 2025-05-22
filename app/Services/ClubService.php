<?php

namespace App\Services;

use App\Models\Club;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ClubService
{
    /**
     * Récupérer tous les clubs avec leurs relations
     * 
     * @return Collection
     */
    public function getAllClubs(): Collection
    {
        return Club::with(['membres', 'activites', 'evenements', 'utilisateurs'])->get();
    }

    /**
     * Créer un nouveau club
     * 
     * @param Request $request
     * @return Club
     */
    public function createClub(Request $request): Club
    {
        try {
            $validated = $request->validate([
                'nom' => 'required|string|max:255',
                'adresse' => 'required|string',
                'telephone' => 'required|string',
                'email' => 'required|email|unique:clubs',
                'site_web' => 'nullable|url',
                'date_creation' => 'required|date',
                'description' => 'nullable|string',
            ]);

            return Club::create($validated);
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Récupérer un club spécifique avec ses relations
     * 
     * @param int $id
     * @return Club
     * @throws ModelNotFoundException
     */
    public function getClubById(int $id): Club
    {
        return Club::with(['membres', 'activites', 'evenements', 'utilisateurs'])->findOrFail($id);
    }

    /**
     * Mettre à jour un club existant
     * 
     * @param Request $request
     * @param int $id
     * @return Club
     * @throws ModelNotFoundException
     */
    public function updateClub(Request $request, int $id): Club
    {
        try {
            $club = Club::findOrFail($id);

            $validated = $request->validate([
                'nom' => 'sometimes|string|max:255',
                'adresse' => 'sometimes|string',
                'telephone' => 'sometimes|string',
                'email' => 'sometimes|email|unique:clubs,email,' . $club->id,
                'site_web' => 'nullable|url',
                'date_creation' => 'sometimes|date',
                'description' => 'nullable|string',
            ]);

            $club->update($validated);
            return $club;
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Supprimer un club
     * 
     * @param int $id
     * @return bool
     * @throws ModelNotFoundException
     */
    public function deleteClub(int $id): bool
    {
        try {
            $club = Club::findOrFail($id);
            return $club->delete();
        } catch (\Exception $e) {
            throw $e;
        }
    }
}