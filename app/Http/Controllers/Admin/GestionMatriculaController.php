<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Matricula;
use App\Models\MatriculaDetalle;
use App\Models\Grupo;
use App\Models\Periodo;
use App\Models\User;
use App\Services\MatriculaService;
use Inertia\Inertia;

class GestionMatriculaController extends Controller
{
    protected $matriculaService;
    public function __construct(MatriculaService $matriculaService)
    {
        $this->matriculaService = $matriculaService;
    }

    public function index(Request $request) {

        $search = $request->input('search');
        $periodoActivo = Periodo::where('estado', 'activo')->first();

        if(!$periodoActivo) {
            return Inertia::render('Admin/Matriculas/Index', [
                'matriculas' => [],
                'filtros' => ['search' => $search],
                'periodoActivo' => 'Ninguno'
            ]);
        }

        $queryMatriculas = Matricula::with(['estudiante', 'detalles.grupo.curso'])
            ->where('periodo_id', $periodoActivo->id);

        if($search) {
            $queryMatriculas->whereHas('estudiante', function ($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }

        $matriculas = $queryMatriculas->orderBy('created_at', 'desc')->get();

        $estudiantesBusqueda = [];
        if($search) {
            $estudiantesBusqueda = User::where('rol', 'estudiante')
                ->where(function ($q) use ($search) {
                    $q->where('email', 'like', "%{$search}%")
                      ->orWhere('name', 'like', "%{$search}%");
                })
                ->take(5)
                ->get()
                ->map(function ($estudiante) use ($periodoActivo) {
                    $estudiante->esta_matriculado = Matricula::where('user_id', $estudiante->id)
                        ->where('periodo_id', $periodoActivo->id)
                        ->exists();
                    return $estudiante;
                });
        }

        return Inertia::render('Admin/Matriculas/Index', [
            'matriculas' => $matriculas,
            'estudiantesBusqueda' => $estudiantesBusqueda,
            'filtros' => ['search' => $search],
            'periodoActivo' => $periodoActivo->nombre
        ]);
    }

    public function create(User $estudiante)
    {
        if ($estudiante->rol !=='estudiante') {
            return redirect()->back()->withErrors(['error' => 'Solo puedes matricular estudiantes.']);
        }

        $periodoActivo = Periodo::where('estado', 'activo')->first();

        if(!$periodoActivo) {
            return redirect()->back()->withErrors(['error' => 'No hay periodo activo para matricular.']);
        }

        $yaMatriculado = Matricula::where('user_id', $estudiante->id)
                                  ->where('periodo_id', $periodoActivo->id)
                                  ->exists();
        if ($yaMatriculado) {
            return redirect()->route('admin.matriculas.index')->withErrors(['error' => 'El estudiante ' . $estudiante->name . ' ya esta matriculado en este periodo.']);
        }

        $gruposDisponibles = $this->matriculaService->obtenerGruposDisponibles($estudiante, $periodoActivo);
        $gruposAgrupados = $gruposDisponibles->groupBy('curso.ciclo');

        return Inertia::render('Admin/Matriculas/Create', [
            'gruposPorCiclo' => $gruposAgrupados,
            'periodo' => $periodoActivo->nombre,
            'estudiante' => $estudiante,
            'limiteCreditos' => 24
        ]);
    }

    public function store(Request $request, User $estudiante)
    {
        $request->validate([
            'grupos_ids' => 'required|array|min:1',
            'grupos_ids.*' => 'exists:grupos,id'
        ]);

        $periodoActivo = Periodo::where('estado', 'activo')->first();

        if(!$periodoActivo) {
            return redirect()->back()->withErrors(['error' => 'No hay periodo activo.']);
        }

        try {
            DB::beginTransaction();

            $gruposSeleccionados = Grupo::with('curso')->whereIn('id', $request->grupos_ids)->lockForUpdate()->get();

            $totalCreditos = $gruposSeleccionados->sum(function($grupo) {
                return $grupo->curso->creditos;
            });

            if ($totalCreditos > 24) {
                throw new \Exception("Has excedido el limite de 24 creditos para este estudiante");
            }

            $matricula = Matricula::create([
                'user_id' => $estudiante->id,
                'periodo_id' => $periodoActivo->id,
                'total_creditos' => $totalCreditos,
                'estado' => 'confirmada'
            ]);

            foreach ($gruposSeleccionados as $grupo) {
                if($grupo->matriculados_actuales >= $grupo->cupos_maximos) {
                    throw new \Exception("El grupo {$grupo->letra} del curso {$grupo->curso->nombre} ya no tiene vacantes.");
                }
                MatriculaDetalle::create([
                    'matricula_id' => $matricula->id,
                    'grupo_id' => $grupo->id
                ]);

                $grupo->increment('matriculados_actuales');
            }
            DB::commit();
            return redirect()->route('admin.matriculas.index')->with('success', 'Matricula generada exitosamente para ' . $estudiante->name);
        } catch(\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Error en la transaccion: ' . $e->getMessage()]);
        }
    }

    public function destroy(Matricula $matricula)
    {
        try {
            DB::beginTransaction();

            $matricula->load('detalles.grupo');
            foreach($matricula->detalles as $detalle) {
                if ($detalle->grupo) {
                    $detalle->grupo->decrement('matriculados_actuales');
                }
            }

            $matricula->delete();
            DB::commit();

            return redirect()->back()->with('success', 'Matricula anulada.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Error al anular matricula: ' . $e->getMessage()]);
        }
    }
}
