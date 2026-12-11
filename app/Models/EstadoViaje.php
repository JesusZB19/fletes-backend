<?php

namespace App\Models;

use Database\Factories\EstadoViajeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nombre'])]
class EstadoViaje extends Model
{
    /** @use HasFactory<EstadoViajeFactory> */
    use HasFactory;

    public function viajes(): HasMany
    {
        return $this->hasMany(Viaje::class, 'id_estado_viaje');
    }
}
