<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Club;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ClubController extends Controller
{
    /**
     * Display a listing of clubs with pagination
     */
    public function index(Request $request)
    {
        try {
            // Get page size from request or default to 15
            $perPage = $request->input('per_page', 15);
            
            // Limit maximum page size to prevent server overload
            $perPage = min($perPage, 50);
            
            // Use paginate instead of all() to prevent timeouts
            $clubs = Club::paginate($perPage);
            
            return response()->json($clubs);
        } catch (\Exception $e) {
            Log::error('Erreur dans ClubController@index: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'Une erreur est survenue lors de la récupération des clubs',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created club
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nom' => 'required|string|max:100',
                'adresse' => 'nullable|string',
                'telephone' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:100',
                'site_web' => 'nullable|string|max:255',
                'date_creation' => 'nullable|date',
                'description' => 'nullable|string'
            ]);
            
            $club = Club::create($validated);
            return response()->json($club, 201);
        } catch (\Exception $e) {
            Log::error('Erreur dans ClubController@store: ' . $e->getMessage());
            
            // Si c'est une erreur de validation, retourner 422
            if ($e instanceof \Illuminate\Validation\ValidationException) {
                return response()->json([
                    'message' => 'Données invalides',
                    'errors' => $e->errors()
                ], 422);
            }
            
            return response()->json([
                'message' => 'Une erreur est survenue lors de la création du club',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display a specific club
     */
    public function show($id)
    {
        try {
            $club = Club::findOrFail($id);
            return response()->json($club);
        } catch (\Exception $e) {
            Log::error('Erreur dans ClubController@show: ' . $e->getMessage());
            
            if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                return response()->json(['message' => 'Club non trouvé'], 404);
            }
            
            return response()->json([
                'message' => 'Une erreur est survenue',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update a specific club
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'nom' => 'sometimes|required|string|max:100',
                'adresse' => 'nullable|string',
                'telephone' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:100',
                'site_web' => 'nullable|string|max:255',
                'date_creation' => 'nullable|date',
                'description' => 'nullable|string'
            ]);
            
            $club = Club::findOrFail($id);
            $club->update($validated);
            return response()->json($club);
        } catch (\Exception $e) {
            Log::error('Erreur dans ClubController@update: ' . $e->getMessage());
            
            if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                return response()->json(['message' => 'Club non trouvé'], 404);
            }
            
            if ($e instanceof \Illuminate\Validation\ValidationException) {
                return response()->json([
                    'message' => 'Données invalides',
                    'errors' => $e->errors()
                ], 422);
            }
            
            return response()->json([
                'message' => 'Une erreur est survenue lors de la mise à jour du club',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove a specific club
     */
    public function destroy($id)
    {
        try {
            $club = Club::findOrFail($id);
            $club->delete();
            return response()->json(null, 204);
        } catch (\Exception $e) {
            Log::error('Erreur dans ClubController@destroy: ' . $e->getMessage());
            
            if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                return response()->json(['message' => 'Club non trouvé'], 404);
            }
            
            return response()->json([
                'message' => 'Une erreur est survenue lors de la suppression du club',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}