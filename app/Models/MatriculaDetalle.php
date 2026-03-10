<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MatriculaDetalle extends Model
{
    use HasFactory;

    protected $table = 'matricula_detalles';

    protected $fillable =[
        'matricula_id', 'grupo_id'
    ];
    public function matricula()
    {
        return $this->belongsTo(Matricula::class);
    }
    public function grupo()
    {
        return $this->belongsTo(Grupo::class);
    }
}
