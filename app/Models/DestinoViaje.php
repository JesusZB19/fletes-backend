<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['id_viaje', 'id_ruta', 'fecha_asignacion', 'fecha_fin'])]
class DestinoViaje extends Model
{
    protected $table = 'destinos_viaje';

    protected function casts(): array
    {
        return [
            'fecha_asignacion' => 'date:Y-m-d',
            'fecha_fin' => 'date:Y-m-d',
        ];
    }

    public function viaje(): BelongsTo
    {
        return $this->belongsTo(Viaje::class, 'id_viaje');
    }

    public function ruta(): BelongsTo
    {
        return $this->belongsTo(Ruta::class, 'id_ruta');
    }
}
