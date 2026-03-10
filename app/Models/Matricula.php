<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Matricula extends Model
{
    use HasFactory;

    protected $table = 'matriculas';

    protected $fillable = [
        'user_id', 'periodo_id', 'total_creditos', 'estado'
    ];

    public function estudiante()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function periodo()
    {
        return $this->belongsTo(Periodo::class);
    }

    public function detalles()
    {
        return $this->hasMany(MatriculaDetalle::class);
    }
}
