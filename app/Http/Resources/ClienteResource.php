<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClienteResource extends JsonResource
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
            'nombre' => $this->nombre,
            'rfc' => $this->rfc,
            'contacto' => $this->contacto,
            'telefono' => $this->telefono,
            'correo' => $this->correo,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
