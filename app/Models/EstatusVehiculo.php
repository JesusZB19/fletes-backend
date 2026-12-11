<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nombre'])]
class EstatusVehiculo extends Model
{
    protected $table = 'estatus_vehiculos';
}
