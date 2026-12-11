<?php

namespace App\Models;

use Database\Factories\AsignacionViajeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'id_viaje',
    'id_chofer',
    'id_vehiculo',
    'fecha_asignacion',
    'odometro_inicio',
    'odometro_fin',
    'fecha_fin',
])]
class AsignacionViaje extends Model
{
    /** @use HasFactory<AsignacionViajeFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'fecha_asignacion' => 'date:Y-m-d',
            'fecha_fin' => 'date:Y-m-d',
            'odometro_inicio' => 'float',
            'odometro_fin' => 'float',
        ];
    }

    public function viaje(): BelongsTo
    {
        return $this->belongsTo(Viaje::class, 'id_viaje');
    }

    public function chofer(): BelongsTo
    {
        return $this->belongsTo(Chofer::class, 'id_chofer');
    }

    public function vehiculo(): BelongsTo
    {
        return $this->belongsTo(Vehiculo::class, 'id_vehiculo');
    }
}
