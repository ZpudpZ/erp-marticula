<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Curso extends Model
{
    use HasFactory;

    protected $table = 'cursos';

    protected $fillable = [
        'codigo', 'nombre', 'creditos', 'horas_teoricas', 'horas_practicas', 'ciclo', 'es_electivo','ruta_electiva', 'plan_estudios_id'
    ];

    public function prerrequisitos()
    {
        return $this->belongsToMany(Curso::class, 'curso_prerrequisito', 'curso_id', 'prerrequisito_id');
    }

    public function abreCursos()
    {
        return $this->belongsToMany(Curso::class, 'curso_prerrequisito', 'prerrequisito_id', 'curso_id');
    }
    public function grupos()
    {
        return $this->hasMany(Grupo::class);
    }
}
