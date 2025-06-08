<?php

namespace App\Http\Controllers;

use App\Models\Membre;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class MembreController extends Controller
{
    /**
     * 📋 ii. AFFICHER - Liste tous les membres
     */
    public function index(Request $request): JsonResponse
    {
        try {
            Log::info('📋 Liste des membres demandée', [
                'user_id' => $request->user()->id,
                'params' => $request->query()
            ]);

            $query = Membre::query();

            // Pagination
            $perPage = $request->get('per_page', 15);
            $perPage = min($perPage, 100); // Limite max

            // Tri
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            
            $allowedSorts = ['id', 'nom', 'prenom', 'email', 'date_adhesion', 'created_at'];
            if (in_array($sortBy, $allowedSorts)) {
                $query->orderBy($sortBy, $sortOrder === 'asc' ? 'asc' : 'desc');
            }

            // Filtres rapides
            if ($request->has('statut')) {
                $query->where('statut', $request->statut);
            }

            if ($request->has('role')) {
                $query->where('role', $request->role);
            }

            if ($request->has('cotisation_payee')) {
                $query->where('cotisation_payee', $request->boolean('cotisation_payee'));
            }

            $membres = $query->paginate($perPage);

            Log::info('✅ Liste des membres récupérée', [
                'count' => $membres->count(),
                'total' => $membres->total()
            ]);

            return response()->json([
                'success' => true,
                'data' => $membres->items(),
                'pagination' => [
                    'current_page' => $membres->currentPage(),
                    'last_page' => $membres->lastPage(),
                    'per_page' => $membres->perPage(),
                    'total' => $membres->total(),
                    'from' => $membres->firstItem(),
                    'to' => $membres->lastItem()
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Erreur liste membres', ['message' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des membres',
                'error' => 'fetch_error'
            ], 500);
        }
    }

    /**
     * 👤 ii. AFFICHER - Afficher un membre spécifique
     */
    public function show(Request $request, $id): JsonResponse
    {
        try {
            Log::info('👤 Détails membre demandés', ['membre_id' => $id]);

            $membre = Membre::findOrFail($id);

            // Charger les relations si demandées
            if ($request->has('with')) {
                $relations = explode(',', $request->with);
                $allowedRelations = ['activites', 'cotisations', 'evenements'];
                $validRelations = array_intersect($relations, $allowedRelations);
                
                if (!empty($validRelations)) {
                    $membre->load($validRelations);
                }
            }

            Log::info('✅ Détails membre récupérés', ['membre_id' => $id]);

            return response()->json([
                'success' => true,
                'data' => $membre
            ]);

        } catch (ModelNotFoundException $e) {
            Log::warning('❌ Membre non trouvé', ['membre_id' => $id]);
            
            return response()->json([
                'success' => false,
                'message' => 'Membre non trouvé',
                'error' => 'not_found'
            ], 404);
            
        } catch (\Exception $e) {
            Log::error('❌ Erreur récupération membre', [
                'membre_id' => $id,
                'message' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du membre',
                'error' => 'fetch_error'
            ], 500);
        }
    }

    /**
     * 🔍 i. RECHERCHER - Rechercher des membres avec filtres
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $query = $request->get('q', '');
            
            Log::info('🔍 Recherche membres', ['query' => $query]);

            if (strlen($query) < 2) {
                return response()->json([
                    'success' => false,
                    'message' => 'La recherche doit contenir au moins 2 caractères',
                    'error' => 'invalid_query'
                ], 400);
            }

            $membres = Membre::where(function($q) use ($query) {
                $q->where('nom', 'like', "%{$query}%")
                  ->orWhere('prenom', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%")
                  ->orWhere('numero_adherent', 'like', "%{$query}%")
                  ->orWhereRaw("CONCAT(prenom, ' ', nom) LIKE ?", ["%{$query}%"]);
            })
            ->limit($request->get('limit', 20))
            ->get();

            Log::info('✅ Recherche membres terminée', [
                'query' => $query,
                'results' => $membres->count()
            ]);

            return response()->json([
                'success' => true,
                'query' => $query,
                'data' => $membres,
                'count' => $membres->count()
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Erreur recherche membres', ['message' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la recherche',
                'error' => 'search_error'
            ], 500);
        }
    }

    /**
     * 📊 i. FILTRER - Filtrer les membres avec critères avancés
     */
    public function filter(Request $request): JsonResponse
    {
        try {
            Log::info('📊 Filtrage membres', ['filters' => $request->all()]);

            $query = Membre::query();

            // Filtres par statut
            if ($request->filled('statut')) {
                $query->where('statut', $request->statut);
            }

            // Filtres par rôle
            if ($request->filled('role')) {
                $query->where('role', $request->role);
            }

            // Filtres par cotisation
            if ($request->has('cotisation_payee')) {
                $query->where('cotisation_payee', $request->boolean('cotisation_payee'));
            }

            // Filtres par dates
            if ($request->filled('date_adhesion_from')) {
                $query->whereDate('date_adhesion', '>=', $request->date_adhesion_from);
            }

            if ($request->filled('date_adhesion_to')) {
                $query->whereDate('date_adhesion', '<=', $request->date_adhesion_to);
            }

            // Filtres par âge
            if ($request->filled('age_min')) {
                $dateMax = now()->subYears($request->age_min)->format('Y-m-d');
                $query->whereDate('date_naissance', '<=', $dateMax);
            }

            if ($request->filled('age_max')) {
                $dateMin = now()->subYears($request->age_max + 1)->format('Y-m-d');
                $query->whereDate('date_naissance', '>', $dateMin);
            }

            // Tri
            $sortBy = $request->get('sort_by', 'nom');
            $sortOrder = $request->get('sort_order', 'asc');
            $query->orderBy($sortBy, $sortOrder);

            $membres = $query->paginate($request->get('per_page', 15));

            Log::info('✅ Filtrage membres terminé', ['count' => $membres->count()]);

            return response()->json([
                'success' => true,
                'data' => $membres->items(),
                'pagination' => [
                    'current_page' => $membres->currentPage(),
                    'last_page' => $membres->lastPage(),
                    'per_page' => $membres->perPage(),
                    'total' => $membres->total()
                ],
                'filters_applied' => $request->except(['page', 'per_page'])
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Erreur filtrage membres', ['message' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du filtrage',
                'error' => 'filter_error'
            ], 500);
        }
    }

    /**
     * ➕ v. AJOUTER - Créer un nouveau membre
     */
    public function store(Request $request): JsonResponse
    {
        try {
            Log::info('➕ Création nouveau membre', ['user_id' => $request->user()->id]);

            // ✅ Validation complète des champs
            $validator = Validator::make($request->all(), [
                'prenom' => 'required|string|max:255',
                'nom' => 'required|string|max:255',
                'email' => 'required|email|unique:membres,email|max:255',
                'telephone' => 'nullable|string|max:20',
                'adresse' => 'nullable|string|max:500',
                'code_postal' => 'nullable|string|max:10',
                'ville' => 'nullable|string|max:100',
                'date_naissance' => 'nullable|date|before:today',
                'numero_adherent' => 'required|string|unique:membres,numero_adherent|max:50',
                'role' => 'sometimes|in:membre,staff,admin_club,super_admin',
                'statut' => 'sometimes|in:actif,inactif,en_attente,suspendu',
                'date_adhesion' => 'nullable|date',
                'date_expiration' => 'nullable|date|after:date_adhesion',
                'cotisation_payee' => 'sometimes|boolean',
                'notes_admin' => 'nullable|string|max:1000'
            ]);

            if ($validator->fails()) {
                Log::warning('❌ Validation échouée création membre', [
                    'errors' => $validator->errors()
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Données invalides',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Valeurs par défaut
            $data = $validator->validated();
            $data['role'] = $data['role'] ?? 'membre';
            $data['statut'] = $data['statut'] ?? 'en_attente';
            $data['date_adhesion'] = $data['date_adhesion'] ?? now()->format('Y-m-d');
            $data['cotisation_payee'] = $data['cotisation_payee'] ?? false;

            // Création du membre
            $membre = Membre::create($data);

            Log::info('✅ Membre créé avec succès', [
                'membre_id' => $membre->id,
                'email' => $membre->email
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Membre créé avec succès',
                'data' => $membre
            ], 201);

        } catch (\Exception $e) {
            Log::error('❌ Erreur création membre', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du membre',
                'error' => 'creation_error'
            ], 500);
        }
    }

    /**
     * ✏️ iii. MODIFIER - Mettre à jour un membre (complet)
     */
    public function update(Request $request, $id): JsonResponse
    {
        try {
            Log::info('✏️ Modification membre', ['membre_id' => $id]);

            $membre = Membre::findOrFail($id);

            // ✅ Validation avec règles de modification
            $validator = Validator::make($request->all(), [
                'prenom' => 'required|string|max:255',
                'nom' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:membres,email,' . $id,
                'telephone' => 'nullable|string|max:20',
                'adresse' => 'nullable|string|max:500',
                'code_postal' => 'nullable|string|max:10',
                'ville' => 'nullable|string|max:100',
                'date_naissance' => 'nullable|date|before:today',
                'numero_adherent' => 'required|string|max:50|unique:membres,numero_adherent,' . $id,
                'role' => 'sometimes|in:membre,staff,admin_club,super_admin',
                'statut' => 'sometimes|in:actif,inactif,en_attente,suspendu',
                'date_adhesion' => 'nullable|date',
                'date_expiration' => 'nullable|date|after:date_adhesion',
                'cotisation_payee' => 'sometimes|boolean',
                'notes_admin' => 'nullable|string|max:1000'
            ]);

            if ($validator->fails()) {
                Log::warning('❌ Validation échouée modification membre', [
                    'membre_id' => $id,
                    'errors' => $validator->errors()
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Données invalides',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Vérifications de permissions pour les rôles
            $currentUser = $request->user();
            if (isset($validator->validated()['role'])) {
                $newRole = $validator->validated()['role'];
                
                // Seuls les super admins peuvent créer d'autres super admins
                if ($newRole === 'super_admin' && $currentUser->role !== 'super_admin') {
                    return response()->json([
                        'success' => false,
                        'message' => 'Permissions insuffisantes pour assigner le rôle super_admin',
                        'error' => 'insufficient_permissions'
                    ], 403);
                }
            }

            $membre->update($validator->validated());

            Log::info('✅ Membre modifié avec succès', ['membre_id' => $id]);

            return response()->json([
                'success' => true,
                'message' => 'Membre modifié avec succès',
                'data' => $membre->fresh()
            ]);

        } catch (ModelNotFoundException $e) {
            Log::warning('❌ Membre non trouvé pour modification', ['membre_id' => $id]);
            
            return response()->json([
                'success' => false,
                'message' => 'Membre non trouvé',
                'error' => 'not_found'
            ], 404);
            
        } catch (\Exception $e) {
            Log::error('❌ Erreur modification membre', [
                'membre_id' => $id,
                'message' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la modification du membre',
                'error' => 'update_error'
            ], 500);
        }
    }

    /**
     * 📝 iii. MODIFIER - Mettre à jour partiellement un membre
     */
    public function updatePartial(Request $request, $id): JsonResponse
    {
        try {
            Log::info('📝 Modification partielle membre', ['membre_id' => $id]);

            $membre = Membre::findOrFail($id);

            // Validation uniquement des champs présents
            $rules = [];
            if ($request->has('prenom')) $rules['prenom'] = 'string|max:255';
            if ($request->has('nom')) $rules['nom'] = 'string|max:255';
            if ($request->has('email')) $rules['email'] = 'email|max:255|unique:membres,email,' . $id;
            if ($request->has('telephone')) $rules['telephone'] = 'nullable|string|max:20';
            if ($request->has('statut')) $rules['statut'] = 'in:actif,inactif,en_attente,suspendu';
            if ($request->has('cotisation_payee')) $rules['cotisation_payee'] = 'boolean';

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Données invalides',
                    'errors' => $validator->errors()
                ], 422);
            }

            $membre->update($validator->validated());

            Log::info('✅ Membre modifié partiellement', ['membre_id' => $id]);

            return response()->json([
                'success' => true,
                'message' => 'Membre modifié avec succès',
                'data' => $membre->fresh()
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Membre non trouvé',
                'error' => 'not_found'
            ], 404);
            
        } catch (\Exception $e) {
            Log::error('❌ Erreur modification partielle membre', [
                'membre_id' => $id,
                'message' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la modification du membre',
                'error' => 'update_error'
            ], 500);
        }
    }

    /**
     * 🗑️ iv. SUPPRIMER - Supprimer un membre (avec validation)
     */
    public function destroy(Request $request, $id): JsonResponse
    {
        try {
            Log::info('🗑️ Suppression membre demandée', [
                'membre_id' => $id,
                'user_id' => $request->user()->id
            ]);

            $membre = Membre::findOrFail($id);

            // ✅ Validations avant suppression
            $validations = [];

            // Vérifier si le membre a des activités en cours
            $activitesEnCours = $membre->activites()->where('est_active', true)->count();
            if ($activitesEnCours > 0) {
                $validations[] = "Le membre est inscrit à {$activitesEnCours} activité(s) en cours";
            }

            // Vérifier si le membre a des cotisations impayées
            $cotisationsImpayees = $membre->cotisations()->where('statut', 'en_attente')->count();
            if ($cotisationsImpayees > 0) {
                $validations[] = "Le membre a {$cotisationsImpayees} cotisation(s) impayée(s)";
            }

            // Vérifier si le membre a des événements à venir
            $evenementsFuturs = $membre->evenements()->where('date_debut', '>', now())->count();
            if ($evenementsFuturs > 0) {
                $validations[] = "Le membre est inscrit à {$evenementsFuturs} événement(s) futur(s)";
            }

            // Si des validations échouent, demander confirmation
            if (!empty($validations) && !$request->boolean('force')) {
                Log::warning('⚠️ Suppression membre bloquée - validations', [
                    'membre_id' => $id,
                    'validations' => $validations
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Suppression impossible sans confirmation',
                    'validations' => $validations,
                    'requires_confirmation' => true,
                    'help' => 'Ajoutez "force=true" pour forcer la suppression'
                ], 409);
            }

            // Sauvegarder les informations avant suppression pour les logs
            $membreInfo = [
                'id' => $membre->id,
                'nom' => $membre->nom,
                'prenom' => $membre->prenom,
                'email' => $membre->email
            ];

            // Suppression
            $membre->delete();

            Log::warning('🗑️ Membre supprimé', [
                'membre_info' => $membreInfo,
                'deleted_by' => $request->user()->id,
                'forced' => $request->boolean('force')
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Membre supprimé avec succès',
                'deleted_membre' => $membreInfo
            ]);

        } catch (ModelNotFoundException $e) {
            Log::warning('❌ Membre non trouvé pour suppression', ['membre_id' => $id]);
            
            return response()->json([
                'success' => false,
                'message' => 'Membre non trouvé',
                'error' => 'not_found'
            ], 404);
            
        } catch (\Exception $e) {
            Log::error('❌ Erreur suppression membre', [
                'membre_id' => $id,
                'message' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du membre',
                'error' => 'deletion_error'
            ], 500);
        }
    }

    /**
     * 🔄 Action spéciale - Changer le statut d'un membre
     */
    public function updateStatus(Request $request, $id): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'statut' => 'required|in:actif,inactif,en_attente,suspendu',
                'raison' => 'nullable|string|max:500'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Statut invalide',
                    'errors' => $validator->errors()
                ], 422);
            }

            $membre = Membre::findOrFail($id);
            $ancienStatut = $membre->statut;
            
            $membre->update([
                'statut' => $request->statut,
                'notes_admin' => $membre->notes_admin . "\n" . now() . " - Changement de statut: {$ancienStatut} → {$request->statut}" . ($request->raison ? " (Raison: {$request->raison})" : "")
            ]);

            Log::info('🔄 Statut membre modifié', [
                'membre_id' => $id,
                'ancien_statut' => $ancienStatut,
                'nouveau_statut' => $request->statut,
                'raison' => $request->raison
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Statut modifié avec succès',
                'data' => $membre->fresh()
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Membre non trouvé',
                'error' => 'not_found'
            ], 404);
        }
    }

    /**
     * 📊 Export des membres
     */
    public function export(Request $request): JsonResponse
    {
        try {
            $format = $request->get('format', 'json');
            $membres = Membre::all();

            if ($format === 'csv') {
                // TODO: Implémenter l'export CSV
                return response()->json([
                    'success' => false,
                    'message' => 'Export CSV non encore implémenté'
                ], 501);
            }

            return response()->json([
                'success' => true,
                'message' => 'Export réussi',
                'data' => $membres,
                'count' => $membres->count(),
                'exported_at' => now()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'export',
                'error' => 'export_error'
            ], 500);
        }
    }
}