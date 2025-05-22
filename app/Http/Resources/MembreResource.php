<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MembreResource extends JsonResource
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
            'nom' => $this->nom,         
            'prenom' => $this->prenom,   
            'adresse' => $this->adresse,
            'code_postal' => $this->code_postal,
            'ville' => $this->ville,
            'pays' => $this->pays,
            'date_naissance' => $this->date_naissance,
            'telephone' => $this->telephone,
            'email' => $this->email,
            'club_id' => $this->club_id,
            'date_inscription' => $this->date_inscription,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            // ...
        ];
    }
}