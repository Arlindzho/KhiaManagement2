<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\MembreResource;

class ActiviteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'club_id' => $this->club_id,
            'nom' => $this->nom,
            'description' => $this->description,
            'jour_semaine' => $this->jour_semaine,
            'heure_debut' => $this->heure_debut,
            'heure_fin' => $this->heure_fin,
            'lieu' => $this->lieu,
            'prix_mensuel' => $this->prix_mensuel,
            'capacite_max' => $this->capacite_max,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            
            // Inclure les membres dans la réponse JSON
            'membres' => MembreResource::collection($this->whenLoaded('membres')),
        ];
    }
}