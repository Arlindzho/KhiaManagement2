<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cotisation extends Model
{
    /** @use HasFactory<\Database\Factories\CotisationFactory> */
    use HasFactory;

    protected $fillable = [
        'membres_id', 'montant', 'date_paiement', 'date_debut', 'date_fin', 
        'statut', 'methode_paiement', 'commentaire'
    ];

    // Relation avec le membre
    public function membre()
    {
        return $this->belongsTo(Membre::class, 'membres_id');
    }
}
