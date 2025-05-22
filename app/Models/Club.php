<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Club extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'adresse',
        'telephone',
        'email',
        'site_web',
        'date_creation',
        'description'
    ];

    // Conversion des dates en objets Carbon
    protected $dates = [
        'date_creation',
        'created_at',
        'updated_at'
    ];

    // Relations
    public function membres()
    {
        return $this->hasMany(Membre::class);
    }

    public function activites()
    {
        return $this->hasMany(Activite::class);
    }

    public function evenements()
    {
        return $this->hasMany(Evenement::class);
    }

    public function utilisateurs()
    {
        return $this->hasMany(Utilisateur::class);
    }
}