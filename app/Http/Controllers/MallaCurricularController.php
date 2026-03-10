<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Models\Curso;

class MallaCurricularController extends Controller
{
    public function index ()
    {
        $user = Auth::user();
    
        $cursos = Curso::where('plan_estudios_id', $user->plan_estudios_id)
            ->with('prerrequisitos')
            ->orderBy('ciclo')
            ->get();

        return Inertia::render('Malla/Index', [
            'cursos' => $cursos,
            'estudiante' => $user->name,
            'plan'=>'Plan de Estudios 2025'
        ]);
    }
}
