<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nombre'])]
class TipoVehiculo extends Model
{
    protected $table = 'tipos_vehiculo';
}
