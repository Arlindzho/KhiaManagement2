<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\EvenementResource;
use App\Services\EvenementService;

class EvenementController extends Controller
{
    protected $evenementService;

    public function __construct(EvenementService $evenementService)
    {
        $this->evenementService = $evenementService;
    }

    public function index()
    {
        return EvenementResource::collection($this->evenementService->getAllEvenements());
    }

    public function store(Request $request)
    {
        try {
            $evenement = $this->evenementService->createEvenement($request);
            return new EvenementResource($evenement);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function show(int $id)
    {
        try {
            $evenement = $this->evenementService->getEvenementById($id);
            return new EvenementResource($evenement);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['error' => 'Événement non trouvé'], 404);
        }
    }

    public function update(Request $request, int $id)
    {
        try {
            $evenement = $this->evenementService->updateEvenement($request, $id);
            return new EvenementResource($evenement);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['error' => 'Événement non trouvé'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function destroy(int $id)
    {
        try {
            $this->evenementService->deleteEvenement($id);
            return response()->json(['message' => 'Événement supprimé avec succès.']);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['error' => 'Événement non trouvé'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}