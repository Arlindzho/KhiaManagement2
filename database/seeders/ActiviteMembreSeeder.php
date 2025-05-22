<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Activite;
use App\Models\Membre;
use Carbon\Carbon;

class ActiviteMembreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Vérifier s'il y a des activités et des membres
        $activites = Activite::all();
        $membres = Membre::all();
        
        if ($activites->isEmpty()) {
            $this->command->error('Aucune activité trouvée. Veuillez d\'abord créer des activités.');
            return;
        }
        
        if ($membres->isEmpty()) {
            $this->command->error('Aucun membre trouvé. Veuillez d\'abord créer des membres.');
            return;
        }
        
        // Supprimer les inscriptions existantes (optionnel, décommentez si nécessaire)
        // DB::table('activite_membre')->truncate();
        
        $today = Carbon::now()->format('Y-m-d');
        
        // Pour chaque activité
        foreach ($activites as $activite) {
            $this->command->info("Traitement de l'activité: {$activite->nom}");
            
            // Sélectionner aléatoirement 2 à 5 membres pour cette activité
            $nombreMembres = rand(2, min(5, $membres->count()));
            $membresSelectionnes = $membres->random($nombreMembres);
            
            foreach ($membresSelectionnes as $membre) {
                // Vérifier si le membre est déjà inscrit à cette activité
                $dejaInscrit = DB::table('activite_membre')
                    ->where('activite_id', $activite->id)
                    ->where('membre_id', $membre->id)
                    ->exists();
                
                if (!$dejaInscrit) {
                    // Créer l'inscription
                    DB::table('activite_membre')->insert([
                        'activite_id' => $activite->id,
                        'membre_id' => $membre->id,
                        'date_inscription' => $today,
                        'statut' => 'Actif',
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                    
                    $this->command->info("  - Membre inscrit: {$membre->prenom} {$membre->nom}");
                } else {
                    $this->command->warn("  - Le membre {$membre->prenom} {$membre->nom} est déjà inscrit à cette activité.");
                }
            }
        }
        
        $this->command->info('Inscriptions aux activités terminées avec succès!');
    }
}