<?php

namespace App\Models;

use Database\Factories\VehiculoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['placa', 'capacidad', 'id_tipo_vehiculo', 'id_estatus_vehiculo'])]
class Vehiculo extends Model
{
    /** @use HasFactory<VehiculoFactory> */
    use HasFactory;

    public function tipoVehiculo(): BelongsTo
    {
        return $this->belongsTo(TipoVehiculo::class, 'id_tipo_vehiculo');
    }

    public function estatusVehiculo(): BelongsTo
    {
        return $this->belongsTo(EstatusVehiculo::class, 'id_estatus_vehiculo');
    }

    public function asignaciones(): HasMany
    {
        return $this->hasMany(AsignacionViaje::class, 'id_vehiculo');
    }

    protected function casts(): array
    {
        return [
            'capacidad' => 'float',
        ];
    }
}
