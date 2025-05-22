<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membre extends Model
{
    /** @use HasFactory<\Database\Factories\MembreFactory> */
    use HasFactory;

    protected $fillable = [
        'club_id', 'nom', 'prenom', 'date_naissance', 'adresse', 'code_postal', 
        'ville', 'pays', 'telephone', 'email', 'date_inscription'
    ];

    protected $dates = [
        'date_naissance',
        'date_inscription'
    ];

    // Relation avec le club
    public function club()
    {
        return $this->belongsTo(Club::class);
    }

    // Relation avec les cotisations
    public function cotisations()
    {
        return $this->hasMany(Cotisation::class, 'membres_id');
    }

    // Relation N:N avec les événements
    public function evenements()
    {
        return $this->belongsToMany(Evenement::class, 'participations_evenements', 'membres_id', 'evenement_id')
            ->withPivot('date_inscription', 'statut', 'a_payé')
            ->withTimestamps();
    }

    // Relation N:N avec les activités
    public function activites()
    {
        return $this->belongsToMany(Activite::class, 'activite_membre', 'membre_id', 'activite_id')
                    ->withPivot('date_inscription', 'statut')
                    ->withTimestamps();
    }

    // Accesseur pour obtenir le nom complet
    public function getNomCompletAttribute()
    {
        return trim($this->prenom . ' ' . $this->nom);
    }
}