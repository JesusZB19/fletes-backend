<?php

namespace App\Models;

use Database\Factories\UbicacionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['id_cliente', 'nombre', 'direccion', 'referencia', 'ciudad', 'estado', 'codigo_postal', 'pais', 'activo'])]
class Ubicacion extends Model
{
    protected $table = 'ubicaciones';

    /** @use HasFactory<UbicacionFactory> */
    use HasFactory;

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }
}
