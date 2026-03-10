<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class PlanEstudio extends Model
{
    use HasFactory;

    protected $table = 'planes_estudios';

    protected $fillable = [
        'nombre',
        'anio_inicio',
        'anio_fin',
        'esta_activo'
    ];
}
