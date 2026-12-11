<?php

namespace App\Models;

use Database\Factories\RutaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['id_origen', 'id_destino', 'activo'])]
class Ruta extends Model
{
    /** @use HasFactory<RutaFactory> */
    use HasFactory;

    public function origen(): BelongsTo
    {
        return $this->belongsTo(Ubicacion::class, 'id_origen');
    }

    public function destino(): BelongsTo
    {
        return $this->belongsTo(Ubicacion::class, 'id_destino');
    }

    public function viajes(): BelongsToMany
    {
        return $this->belongsToMany(Viaje::class, 'destinos_viaje', 'id_ruta', 'id_viaje')
            ->withPivot(['fecha_asignacion', 'fecha_fin'])
            ->withTimestamps();
    }
}
