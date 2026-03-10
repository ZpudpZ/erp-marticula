<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Grupo;
use App\Models\Curso;
use App\Models\Periodo;
use Inertia\Inertia;

class GrupoController extends Controller
{
    public function index()
    {
        $grupos = Grupo::with(['curso', 'periodo'])
            ->orderBy('periodo_id', 'desc')
            ->orderBy('curso_id')
            ->orderBy('letra')
            ->get();
        $cursos = Curso::orderBy('ciclo')->orderBy('nombre')->get();
        $periodos = Periodo::orderBy('id', 'desc')->get();

        return Inertia::render('Admin/Grupos/Index', [
            'grupos' => $grupos,
            'cursos' => $cursos,
            'periodos' => $periodos
        ]);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'curso_id' => 'required|exists:cursos,id',
            'periodo_id' => 'required|exists:periodos,id',
            'letra' => [
                'required',
                'string',
                'max:2',
                Rule::unique('grupos')->where(function ($query) use ($request) {
                    return $query->where('curso_id', $request->curso_id)
                                 ->where('periodo_id', $request->periodo_id);
                })
            ],
            'turno' => 'required|in:mañana,tarde',
            'cupos_maximos' => 'required|integer|min:1|max:100'
        ]);
        Grupo::create($validated);
        return redirect()->back()->with('success', 'Grupo Creado.');
    }

    public function update(Request $request, Grupo $grupo)
    {
        $validated = $request->validate([
            'curso_id' => 'required|exists:cursos,id',
            'periodo_id' => 'required|exists:periodos,id',
            'letra' => [
                'required',
                'string',
                'max:2',
                Rule::unique('grupos')->where(function ($query) use ($request) {
                    return $query->where('curso_id', $request->curso_id)
                                 ->where('periodo_id', $request->periodo_id);
                })->ignore($grupo->id)
            ],
            'turno' => 'required|in:mañana,tarde',
            'cupos_maximos' => 'required|integer|min:1|max:100'
        ]);

        if($validated['cupos_maximos'] < $grupo->matriculados_actuales) {
            return redirect()->back()->withErrors(['error' => 'No puedes reducir los matriculados a un numero menor que los estudiantes ya matriculas ('.$grupo->matriculados_actuales . ').']);
        }

        $grupo->update($validated);
        return redirect()->back()->with('success', 'Grupo actualizado.');
    }

    public function destroy(Grupo $grupo) {
        if($grupo->matriculados_actuales > 0) {
            return redirect()->back()->withErrors(['error' => 'No se puede eliminar este grupo porque ya tiene estudiantes matriculados.']);
        }
        $grupo->delete();

        return redirect()->back()->with('success', 'Grupo Eliminado.');
    }
}
