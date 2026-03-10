<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Periodo extends Model
{
    use HasFactory;

    protected $table = 'periodos';

    protected $fillable = [
        'nombre', 'fecha_inicio', 'fecha_fin', 'fecha_inicio_matricula', 'fecha_fin_matricula',
        'inicio_edicion', 'fin_edicion', 'tipo', 'estado'
    ];

    protected $casts =[
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'fecha_inicio_matricula' => 'date',
        'fecha_fin_matricula' => 'date',
        'inicio_edicion' => 'date',
        'fin_edicion' => 'date'
    ];
}
