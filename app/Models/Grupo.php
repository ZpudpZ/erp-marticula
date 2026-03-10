<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Grupo extends Model
{
    use HasFactory;
    protected $table = 'grupos';
    protected $fillable =[
        'curso_id', 'periodo_id', 'docente_id', 'letra', 'turno', 'cupos_maximos', 'matriculados_actuales'
    ];
    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }
    public function periodo()
    {
        return $this->belongsTo(Periodo::class);
    }
    public function matriculaDetalles()
    {
        return $this->hasMany(MatriculaDetalle::class);
    }
}
