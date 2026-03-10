<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

use App\Services\MatriculaService;
use App\Models\Matricula;
use App\Models\MatriculaDetalle;
use App\Models\Grupo;
use App\Models\Periodo;

class MatriculaController extends Controller
{
    protected $matriculaService;

    public function __construct(MatriculaService $matriculaService)
    {
        $this->matriculaService = $matriculaService;
    }

    public function index()
    {
        $estudiante = Auth::user();
        $periodoActivo = Periodo::where('estado', 'activo')->first();

        if (!$periodoActivo) {
            return Inertia::render('Matricula/Inscripcion', [
                'error' => 'No hay ningún proceso de matrícula activo en este momento.',
                'gruposPorCiclo' => [],
                'periodo' => null
            ]);
        }

        $yaMatriculado = Matricula::where('user_id', $estudiante->id)
                                  ->where('periodo_id', $periodoActivo->id)
                                  ->exists();

        // EL CAMBIO DE UX ESTÁ AQUÍ
        if ($yaMatriculado) {
            // Si intenta entrar al formulario pero ya tiene matrícula, lo redirigimos a su ficha
            return redirect()->route('matricula.ficha')
                             ->with('info', 'Ya te encuentras matriculado en este semestre. Aquí está tu constancia.');
        }

        $gruposDisponibles = $this->matriculaService->obtenerGruposDisponibles($estudiante, $periodoActivo);
        $gruposAgrupados = $gruposDisponibles->groupBy('curso.ciclo');

        return Inertia::render('Matricula/Inscripcion', [
            'gruposPorCiclo' => $gruposAgrupados,
            'periodo' => $periodoActivo->nombre,
            'estudiante' => $estudiante->name,
            'limiteCreditos' => 24,
            'error' => null
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'grupos_ids' => 'required|array|min:1',
            'grupos_ids.*' => 'exists:grupos,id',
        ]);

        $estudiante = Auth::user();
        $periodoActivo = Periodo::where('estado', 'activo')->first();

        if (!$periodoActivo) {
            return redirect()->back()->withErrors(['error' => 'No hay periodo activo.']);
        }

        $yaMatriculado = Matricula::where('user_id', $estudiante->id)
                                  ->where('periodo_id', $periodoActivo->id)
                                  ->exists();

        if ($yaMatriculado) {
            // Aquí lo dejamos como un error por si intentó hacer un envío forzado por consola
            return redirect()->back()->withErrors(['error' => 'Transacción rechazada: Ya posees una matrícula activa en este semestre.']);
        }

        try {
            DB::beginTransaction();

            $gruposSeleccionados = Grupo::with('curso')->whereIn('id', $request->grupos_ids)->lockForUpdate()->get();

            $totalCreditos = $gruposSeleccionados->sum(function($grupo) {
                return $grupo->curso->creditos;
            });

            if ($totalCreditos > 24) {
                throw new \Exception("Has excedido el límite de 24 créditos.");
            }

            $matricula = Matricula::create([
                'user_id' => $estudiante->id,
                'periodo_id' => $periodoActivo->id,
                'total_creditos' => $totalCreditos,
                'estado' => 'confirmada'
            ]);

            foreach ($gruposSeleccionados as $grupo) {
                if ($grupo->matriculados_actuales >= $grupo->cupos_maximos) {
                    throw new \Exception("El grupo {$grupo->letra} del curso {$grupo->curso->nombre} ya no tiene vacantes.");
                }
                MatriculaDetalle::create([
                    'matricula_id' => $matricula->id,
                    'grupo_id' => $grupo->id
                ]);

                $grupo->increment('matriculados_actuales');
            }

            DB::commit();

            // EL SEGUNDO CAMBIO DE UX ESTÁ AQUÍ
            // Antes recargaba la página, ahora lo manda directo a su constancia PDF
            return redirect()->route('matricula.ficha');

        } catch(\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show()
    {
        $estudiante = Auth::user();
        $periodoActivo = Periodo::where('estado', 'activo')->first();

        if (!$periodoActivo) {
            return redirect()->route('dashboard')->withErrors(['error' => 'No hay periodo activo.']);
        }

        $matricula = Matricula::with(['detalles.grupo.curso'])
            ->where('user_id', $estudiante->id)
            ->where('periodo_id', $periodoActivo->id)
            ->first();

        if (!$matricula) {
            return redirect()->route('matricula.index')->with('error', 'Aún no te has matriculado.');
        }

        return Inertia::render('Matricula/Ficha', [
            'matricula' => $matricula,
            'periodo' => $periodoActivo->nombre,
            'estudiante' => $estudiante
        ]);
    }
}
