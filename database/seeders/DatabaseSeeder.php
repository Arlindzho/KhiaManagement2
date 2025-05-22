<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Club;
use App\Models\Utilisateur;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Créer un club avec tous les champs nécessaires basés sur votre migration
        $club = Club::create([
            'nom' => 'Club Principal',
            'adresse' => '123 Rue Exemple',
            'telephone' => '0123456789',
            'email' => 'club@example.com',
            'site_web' => 'http://example.com',
            'date_creation' => now(),
            'description' => 'Club par défaut pour les tests'
        ]);

        // Créer un utilisateur standard Laravel (si nécessaire)
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('test123')
        ]);
        
        // Créer un administrateur avec le modèle Utilisateur personnalisé
        Utilisateur::create([
            'club_id' => $club->id,
            'nom_utilisateur' => 'admin',
            'mot_de_passe' => Hash::make('test123'),
            'nom' => 'Admin',
            'prenom' => 'User',
            'email' => 'admin@example.com',
            'role' => 'super_admin',
            'est_actif' => true,
            'dernier_login' => now()
        ]);
        
        // Créer un utilisateur de niveau "staff" pour tester différents rôles
        Utilisateur::create([
            'club_id' => $club->id,
            'nom_utilisateur' => 'staff',
            'mot_de_passe' => Hash::make('test123'),
            'nom' => 'Staff',
            'prenom' => 'User',
            'email' => 'staff@example.com',
            'role' => 'staff',
            'est_actif' => true,
            'dernier_login' => now()
        ]);
    }
}