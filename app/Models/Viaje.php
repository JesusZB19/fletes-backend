<?php

namespace App\Models;

use Database\Factories\ViajeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'id_cliente',
    'id_estado_viaje',
    'fecha_solicitud',
    'fecha_entrega_estimada',
    'fecha_inicio',
    'fecha_entrega',
    'fecha_fin',
    'motivo_cancelacion',
    'importe_cliente_mxn',
    'descripcion_carga',
    'peso_kg',
    'volumen_m3',
])]
class Viaje extends Model
{
    /** @use HasFactory<ViajeFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'fecha_solicitud' => 'date:Y-m-d',
            'fecha_entrega_estimada' => 'date:Y-m-d',
            'fecha_inicio' => 'date:Y-m-d',
            'fecha_entrega' => 'date:Y-m-d',
            'fecha_fin' => 'date:Y-m-d',
            'peso_kg' => 'float',
            'volumen_m3' => 'float',
            'importe_cliente_mxn' => 'float',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }

    public function rutas(): BelongsToMany
    {
        return $this->belongsToMany(Ruta::class, 'destinos_viaje', 'id_viaje', 'id_ruta')
            ->withPivot(['fecha_asignacion', 'fecha_fin'])
            ->withTimestamps();
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoViaje::class, 'id_estado_viaje');
    }

    public function asignaciones(): HasMany
    {
        return $this->hasMany(AsignacionViaje::class, 'id_viaje');
    }

    public function asignacionVigente(): HasMany
    {
        return $this->asignaciones()->whereNull('fecha_fin');
    }

    public function destinos(): HasMany
    {
        return $this->hasMany(DestinoViaje::class, 'id_viaje');
    }

    public function destinoVigente(): HasMany
    {
        return $this->destinos()->whereNull('fecha_fin');
    }

    public function getIdRutaAttribute(): ?int
    {
        return $this->destinoVigente()->value('id_ruta');
    }

    public function getRutaAttribute(): ?Ruta
    {
        return $this->destinoVigente()->with('ruta')->first()?->ruta;
    }
}
