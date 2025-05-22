<?php

namespace App\Http\Controllers;

use App\Models\Log;
use App\Services\LogService;
use Illuminate\Http\Request;
use App\Http\Resources\LogResource;
use App\Http\Resources\LogCollection;

class LogController extends Controller
{
    protected $logService;

    /**
     * Constructeur du contrôleur
     * 
     * @param LogService $logService
     */
    public function __construct(LogService $logService)
    {
        $this->logService = $logService;
    }

    /**
     * Afficher une liste des logs.
     */
    public function index()
    {
        $logs = $this->logService->getAllLogs();
        return view('logs.index', compact('logs'));
    }

    /**
     * API pour récupérer la liste des logs.
     */
    public function list()
    {
        $logs = $this->logService->getAllLogs();
        return new LogCollection($logs);
    }

    /**
     * Afficher le formulaire de création d'un nouveau log.
     */
    public function create()
    {
        return view('logs.create');
    }

    /**
     * Enregistrer un nouveau log dans la base de données.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'utilisateur_id' => 'required|exists:utilisateurs,id',
            'action' => 'required|string|max:255',
            'description' => 'required|string',
            'date_creation' => 'nullable|date',
        ]);
        
        try {
            $log = $this->logService->createLog($validated);
            
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Log créé avec succès',
                    'log' => new LogResource($log)
                ], 201);
            }
            
            return redirect()->route('logs.index')
                ->with('success', 'Log créé avec succès.');
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Erreur lors de la création du log',
                    'error' => $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', 'Erreur lors de la création du log: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Afficher les détails d'un log spécifique.
     */
    public function show(int $id)
    {
        $log = $this->logService->getLogById($id);
        return view('logs.show', compact('log'));
    }

    /**
     * API pour récupérer un log spécifique.
     */
    public function get(int $id)
    {
        $log = $this->logService->getLogById($id);
        return new LogResource($log);
    }

    /**
     * Afficher le formulaire d'édition d'un log.
     */
    public function edit(int $id)
    {
        $log = $this->logService->getLogById($id);
        return view('logs.edit', compact('log'));
    }

    /**
     * Mettre à jour un log spécifique dans la base de données.
     */
    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'utilisateur_id' => 'sometimes|required|exists:utilisateurs,id',
            'action' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'date_creation' => 'nullable|date',
        ]);
        
        try {
            $log = $this->logService->updateLog($id, $validated);
            
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Log mis à jour avec succès',
                    'log' => new LogResource($log)
                ]);
            }
            
            return redirect()->route('logs.index')
                ->with('success', 'Log mis à jour avec succès.');
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Erreur lors de la mise à jour du log',
                    'error' => $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour du log: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Supprimer un log spécifique de la base de données.
     */
    public function destroy(int $id)
    {
        try {
            $this->logService->deleteLog($id);
            
            if (request()->wantsJson()) {
                return response()->json(['message' => 'Log supprimé avec succès']);
            }
            
            return redirect()->route('logs.index')
                ->with('success', 'Log supprimé avec succès.');
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return response()->json([
                    'message' => 'Erreur lors de la suppression du log',
                    'error' => $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression du log: ' . $e->getMessage());
        }
    }
}