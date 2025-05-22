<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evenement extends Model
{
    /** @use HasFactory<\Database\Factories\EvenementFactory> */
    use HasFactory;

    protected $fillable = [
        'club_id', 'nom', 'description', 'date_debut', 'date_fin', 
        'lieu', 'places_disponibles', 'prix_entree'
    ];

    // Relation avec le club
    public function club()
    {
        return $this->belongsTo(Club::class);
    }

    // Relation N:N avec les membres
    public function membres()
    {
        return $this->belongsToMany(Membre::class, 'participations_evenements', 'evenement_id', 'membres_id')
            ->withPivot('date_inscription', 'statut', 'a_payé')
            ->withTimestamps();
    }
}
