<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Periodo;
use Inertia\Inertia;

class PeriodoController extends Controller
{
    //Muestra los periodos
    public function index() {
        //Se trae todos los periodos
        $periodos = Periodo::orderBy('id', 'desc')->get();

        return Inertia::render('Admin/Periodos/Index', [
            'periodos' => $periodos
        ]);
    }

    //Guarda un nuevo periodo en el DB
    public function store(Request $request)
    {
        //Validacion
        $validated = $request->validate([
            'nombre' => 'required|string|unique:periodos,nombre|max:255',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'fecha_inicio_matricula' => 'nullable|date',
            'fecha_fin_matricula' => 'nullable|date|after_or_equal:fecha_inicio_matricula',
            'tipo' => 'required|in:regular,vacacional',
            'estado' => 'required|in:activo,cerrado',
        ]);
        //Regla: si el nuevo es activo se cierra los demas
        if($validated['estado'] === 'activo') {
            Periodo::where('estado', 'activo')->update(['estado' => 'cerrado']);
        }

        Periodo::create($validated);

        return redirect()->back()->with('success', 'Periodo academico creado.');
    }

    //Actualiza un periodo existente
    public function update(Request $request, Periodo $periodo)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:periodos,nombre,' . $periodo->id,
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'fecha_inicio_matricula' => 'nullable|date',
            'fecha_fin_matricula' => 'nullable|date|after_or_equal:fecha_inicio_matricula',
            'tipo' => 'required|in:regular,vacacional',
            'estado' => 'required|in:activo,cerrado',
        ]);
        //Regla: si se cambia a activo se cierra el resto
        if($validated['estado'] === 'activo' && $periodo->estado !== 'activo') {
            Periodo::where('id', '!=', $periodo->id)->where('estado', 'activo')->update(['estado' => 'cerrado']);
        }
        $periodo->update($validated);
        return redirect()->back()->with('success', 'Periodo actualizado.');
    }

    //Elimina un periodo
    public function destroy(Periodo $periodo)
    {
        if($periodo->grupos()->count() > 0 || $periodo->matriculas()->count()> 0) {
            return redirect()->back()->withErrors(['error' => 'No se puede eliminar este periodo porque ya tiene grupos o matriculas registradas.']);
        }
        $periodo->delete();
        return redirect()->back()->with('success', 'Periodo eliminado del sistema');
    }
}
