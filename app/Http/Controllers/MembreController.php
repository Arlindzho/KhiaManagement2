<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\MembreResource;
use App\Services\MembreService;

class MembreController extends Controller
{
    protected $membreService;

    public function __construct(MembreService $membreService)
    {
        $this->membreService = $membreService;
    }

    public function index()
    {
        return MembreResource::collection($this->membreService->getAllMembres());
    }

    public function store(Request $request)
    {
        try {
            $membre = $this->membreService->createMembre($request);
            return new MembreResource($membre);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function show(int $id)
    {
        try {
            $membre = $this->membreService->getMembreById($id);
            return new MembreResource($membre);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['error' => 'Membre non trouvé'], 404);
        }
    }

    public function update(Request $request, int $id)
    {
        try {
            $membre = $this->membreService->updateMembre($request, $id);
            return new MembreResource($membre);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['error' => 'Membre non trouvé'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function destroy(int $id)
    {
        try {
            $this->membreService->deleteMembre($id);
            return response()->json(['message' => 'Membre supprimé avec succès.']);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['error' => 'Membre non trouvé'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}