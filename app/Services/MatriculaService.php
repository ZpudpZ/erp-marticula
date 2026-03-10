<?php

namespace App\Services;

use App\Models\User;
use App\Models\Periodo;
use App\Models\Grupo;

class MatriculaService
{
    public function calcularSemestreTope(User $estudiante, Periodo $periodo)
    {
        $anioPeriodo = (int) substr($periodo->nombre, 0, 4);
        $cohorte = $estudiante->cohorte;
        $diferenciaAnios = $anioPeriodo - $cohorte;
        $semestreTope = ($diferenciaAnios * 2) + 2;
        return $semestreTope > 0 ? $semestreTope : 2;
    }
    public function obtenerGruposDisponibles(User $estudiante, Periodo $periodo)
    {
        $semestreTope = $this->calcularSemestreTope($estudiante, $periodo);
        $grupos = Grupo::with(['curso.prerrequisitos'])
            ->where('periodo_id', $periodo->id)
            ->whereHas('curso', function ($query) use ($semestreTope, $estudiante){
                //Regla 1: Solo cursos de la malla
                $query->where('plan_estudios_id', $estudiante->plan_estudios_id)
                    //Regla 2 : Solo cursos hasta su promo
                    ->where('ciclo', '<=', $semestreTope);
            })
            //Regla 3: El grupo tenga vacantes
            ->whereRaw('matriculados_actuales < cupos_maximos')
            ->get();

            //---funcion quitar cursos aprobados

            return $grupos;
    }
}
