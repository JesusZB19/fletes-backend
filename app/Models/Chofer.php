<?php

namespace App\Models;

use Database\Factories\ChoferFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nombre', 'licencia', 'telefono', 'estatus'])]
class Chofer extends Model
{
    protected $table = 'choferes';

    /** @use HasFactory<ChoferFactory> */
    use HasFactory;
}
