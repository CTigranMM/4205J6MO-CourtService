<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ReservationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
public function toArray(Request $request): array
{
    return [
        'id' => $this->id,
        'date_heure_debut' => $this->date_heure_debut?->toISOString(),
        'date_heure_fin' => $this->date_heure_fin?->toISOString(),
        'statut' => $this->statut,
        'document_url' => $this->document_path
            ? Storage::disk('public')->url($this->document_path)
            : null,
        'terrain' => $this->whenLoaded('terrain', fn () => [
            'id' => $this->terrain->id,
            'nom_terrain' => $this->terrain->nom_terrain,
            'surface' => $this->terrain->surface,
            'emplacement' => $this->terrain->emplacement,
        ]),
        'user' => $this->whenLoaded('user', fn () => [
            'id' => $this->user->id,
            'name' => $this->user->name,
        ]),
    ];
}
}
