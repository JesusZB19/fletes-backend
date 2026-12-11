<?php

namespace App\Models;

use Database\Factories\ChoferFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nombre', 'licencia', 'telefono', 'id_estatus_chofer'])]
class Chofer extends Model
{
    protected $table = 'choferes';

    /** @use HasFactory<ChoferFactory> */
    use HasFactory;

    public function estatusChofer(): BelongsTo
    {
        return $this->belongsTo(EstatusChofer::class, 'id_estatus_chofer');
    }

    public function asignaciones(): HasMany
    {
        return $this->hasMany(AsignacionViaje::class, 'id_chofer');
    }
}
