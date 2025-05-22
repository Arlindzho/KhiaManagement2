<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EvenementResource extends JsonResource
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
            'date_debut' => $this->date_debut,
            'date_fin' => $this->date_fin,
            'lieu' => $this->lieu,
            'places_disponibles' => $this->places_disponibles,
            'prix_entree' => $this->prix_entree,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'membres' => $this->when($request->includes == 'membres', function () {
                return $this->membres;
            }),
        ];
    }
}