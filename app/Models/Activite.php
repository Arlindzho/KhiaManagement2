<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activite extends Model
{
    /** @use HasFactory<\Database\Factories\ActiviteFactory> */
    use HasFactory;

    protected $fillable = [
        'club_id', 'nom', 'description', 'jour_semaine', 'heure_debut', 
        'heure_fin', 'lieu', 'prix_mensuel', 'capacite_max'
    ];

    // Relation avec le club
    public function club()
    {
        return $this->belongsTo(Club::class);
    }

    // Relation avec les membres inscrits
    public function membres()
    {
        return $this->belongsToMany(Membre::class, 'activite_membre', 'activite_id', 'membre_id')
                    ->withPivot('date_inscription', 'statut')
                    ->withTimestamps();
    }

    // Accès aux données formatées pour les membres inscrits
    public function getMembresInscritsAttribute()
    {
        $result = [];
        foreach ($this->membres as $membre) {
            $result[] = [
                'membre_id' => $membre->id,
                'activite_id' => $this->id,
                'nom_complet' => $membre->nom_complet,
                'telephone' => $membre->telephone,
                'email' => $membre->email,
                'membre' => $membre,
                'date_inscription' => $membre->pivot->date_inscription,
                'statut' => $membre->pivot->statut
            ];
        }
        return $result;
    }
}