<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\CotisationResource;
use App\Services\CotisationService;

class CotisationController extends Controller
{
    protected $cotisationService;

    public function __construct(CotisationService $cotisationService)
    {
        $this->cotisationService = $cotisationService;
    }

    public function index()
    {
        return CotisationResource::collection($this->cotisationService->getAllCotisations());
    }

    public function store(Request $request)
    {
        try {
            $cotisation = $this->cotisationService->createCotisation($request);
            return new CotisationResource($cotisation);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function show(int $id)
    {
        try {
            $cotisation = $this->cotisationService->getCotisationById($id);
            return new CotisationResource($cotisation);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['error' => 'Cotisation non trouvée'], 404);
        }
    }

    public function update(Request $request, int $id)
    {
        try {
            $cotisation = $this->cotisationService->updateCotisation($request, $id);
            return new CotisationResource($cotisation);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['error' => 'Cotisation non trouvée'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function destroy(int $id)
    {
        try {
            $this->cotisationService->deleteCotisation($id);
            return response()->json(['message' => 'Cotisation supprimée avec succès.']);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['error' => 'Cotisation non trouvée'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}