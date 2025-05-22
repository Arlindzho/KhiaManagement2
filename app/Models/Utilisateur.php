<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class Utilisateur extends Model
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'utilisateurs';

    protected $fillable = [
        'club_id',
        'nom_utilisateur',
        'mot_de_passe',
        'nom',
        'prenom',
        'email',
        'role',
        'dernier_login',
        'est_actif',
    ];

    protected $hidden = [
        'mot_de_passe',
        'remember_token',
    ];

    protected $casts = [
        'est_actif'     => 'boolean',
        'dernier_login' => 'datetime',
    ];

    /**
     * Override the default password field for authentication.
     * @return string
     */
    public function getAuthPassword()
    {
        return $this->mot_de_passe;
    }

    /** Relation avec le club */
    public function club()
    {
        return $this->belongsTo(Club::class);
    }

    /** Relation avec les logs */
    public function logs()
    {
        return $this->hasMany(Log::class, 'utilisateur_id');
    }
}
