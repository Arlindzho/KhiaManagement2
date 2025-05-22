<?php

namespace App\Http\Controllers;

use App\Models\Activite;
use App\Models\Membre;
use Illuminate\Http\Request;
use App\Http\Resources\ActiviteResource;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ActiviteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        // Vérifier si l'inclusion des membres est demandée
        $query = Activite::query();
        
        if ($request->has('includes') && $request->input('includes') === 'membres') {
            $query->with('membres');
        }
        
        $activites = $query->get();
        
        return ActiviteResource::collection($activites);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'club_id' => 'required|exists:clubs,id',
                'nom' => 'required|string|max:255',
                'description' => 'nullable|string',
                'jour_semaine' => 'required|string|max:50',
                'heure_debut' => 'required|string|max:50',
                'heure_fin' => 'nullable|string|max:50',
                'lieu' => 'required|string|max:255',
                'prix_mensuel' => 'nullable|numeric',
                'capacite_max' => 'nullable|integer|min:1'
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()], 422);
            }

            $activite = Activite::create($request->all());
            
            // Charger la relation membres
            $activite->load('membres');
            
            return new ActiviteResource($activite);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Request $request, $id)
    {
        try {
            $query = Activite::query();
            
            // Vérifier si l'inclusion des membres est demandée
            if ($request->has('includes') && $request->input('includes') === 'membres') {
                $query->with('membres');
            }
            
            $activite = $query->findOrFail($id);
            
            return new ActiviteResource($activite);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Activité non trouvée'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $activite = Activite::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'club_id' => 'sometimes|required|exists:clubs,id',
                'nom' => 'sometimes|required|string|max:255',
                'description' => 'nullable|string',
                'jour_semaine' => 'sometimes|required|string|max:50',
                'heure_debut' => 'sometimes|required|string|max:50',
                'heure_fin' => 'nullable|string|max:50',
                'lieu' => 'sometimes|required|string|max:255',
                'prix_mensuel' => 'nullable|numeric',
                'capacite_max' => 'nullable|integer|min:1'
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()], 422);
            }

            $activite->update($request->all());
            
            // Charger la relation membres
            $activite->load('membres');
            
            return new ActiviteResource($activite);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Activité non trouvée'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $activite = Activite::findOrFail($id);
            $activite->delete();
            
            return response()->json(['message' => 'Activité supprimée avec succès'], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Activité non trouvée'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Inscrire un membre à une activité
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $activiteId
     * @param  int  $membreId
     * @return \Illuminate\Http\JsonResponse
     */
    public function inscrireMembre(Request $request, $activiteId, $membreId)
    {
        try {
            $activite = Activite::findOrFail($activiteId);
            $membre = Membre::findOrFail($membreId);

            // Vérifier si le membre est déjà inscrit
            if ($activite->membres()->where('membre_id', $membreId)->exists()) {
                return response()->json([
                    'error' => 'Ce membre est déjà inscrit à cette activité'
                ], 422);
            }

            // Vérifier si la capacité maximale est atteinte
            if ($activite->capacite_max && $activite->membres->count() >= $activite->capacite_max) {
                return response()->json([
                    'error' => 'La capacité maximale de cette activité est atteinte'
                ], 422);
            }

            // Préparer les données d'inscription
            $pivotData = [
                'date_inscription' => $request->input('date_inscription', now()->format('Y-m-d')),
                'statut' => $request->input('statut', 'Actif')
            ];

            // Inscrire le membre
            $activite->membres()->attach($membreId, $pivotData);
            
            // Recharger l'activité avec ses membres
            $activite->load('membres');

            return new ActiviteResource($activite);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Activité ou membre non trouvé'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Désinscrire un membre d'une activité
     *
     * @param  int  $activiteId
     * @param  int  $membreId
     * @return \Illuminate\Http\JsonResponse
     */
    public function desinscrireMembre($activiteId, $membreId)
    {
        try {
            $activite = Activite::findOrFail($activiteId);
            $membre = Membre::findOrFail($membreId);

            // Vérifier si le membre est inscrit
            if (!$activite->membres()->where('membre_id', $membreId)->exists()) {
                return response()->json([
                    'error' => 'Ce membre n\'est pas inscrit à cette activité'
                ], 422);
            }

            // Désinscrire le membre
            $activite->membres()->detach($membreId);
            
            // Recharger l'activité avec ses membres
            $activite->load('membres');

            return new ActiviteResource($activite);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Activité ou membre non trouvé'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}