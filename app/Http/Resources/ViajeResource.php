<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ViajeResource extends JsonResource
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
            'id_cliente' => $this->id_cliente,
            'id_ruta' => $this->destinoVigente->first()?->id_ruta,
            'id_estado_viaje' => $this->id_estado_viaje,
            'fecha_solicitud' => $this->fecha_solicitud?->format('Y-m-d'),
            'fecha_entrega_estimada' => $this->fecha_entrega_estimada?->format('Y-m-d'),
            'fecha_inicio' => $this->fecha_inicio?->format('Y-m-d'),
            'fecha_entrega' => $this->fecha_entrega?->format('Y-m-d'),
            'fecha_fin' => $this->fecha_fin?->format('Y-m-d'),
            'motivo_cancelacion' => $this->motivo_cancelacion,
            'importe_cliente_mxn' => $this->importe_cliente_mxn,
            'descripcion_carga' => $this->descripcion_carga,
            'peso_kg' => $this->peso_kg,
            'volumen_m3' => $this->volumen_m3,
            'cliente' => new ClienteResource($this->whenLoaded('cliente')),
            'ruta' => new RutaResource($this->destinoVigente->first()?->ruta),
            'estado' => new EstadoViajeResource($this->whenLoaded('estado')),
            'asignacion_vigente' => new AsignacionViajeResource(
                $this->whenLoaded('asignacionVigente')->first()
            ),
            'asignaciones' => AsignacionViajeResource::collection($this->whenLoaded('asignaciones')),
            'destino_vigente' => new DestinoViajeResource($this->whenLoaded('destinoVigente')->first()),
            'destinos' => DestinoViajeResource::collection($this->whenLoaded('destinos')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
