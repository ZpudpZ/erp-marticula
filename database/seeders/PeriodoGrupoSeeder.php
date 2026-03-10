<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Periodo;
use App\Models\Curso;
use App\Models\Grupo;
use Carbon\Carbon;
use Laravel\Prompts\Grid;

class PeriodoGrupoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $periodo = Periodo::create ([
        'nombre' => '2026-I',
        'fecha_inicio' => Carbon::create('2026', '04', '01'),
        'fecha_fin' => Carbon::create('2026', '08', '15'),
        'fecha_inicio_matricula' => Carbon::now()->subDays(2), //La matricula empezo hace 2 dias
        'fecha_fin_matricula' => Carbon::now()->addDays(5), //Termina en 5 dias
        'tipo' => 'regular',
        'estado' => 'activo'
        ]);

        $cursos = Curso::all();

        foreach ($cursos as $curso) {
            //Grupo A - Turno Maniana
            Grupo::create([
                'curso_id' => $curso->id,
                'periodo_id' => $periodo->id,
                //'docente_id' => null //Sin docente por ahora
                'letra' => 'A',
                'turno' => 'mañana',
                'cupos_maximos' => 30,
                'matriculados_actuales' => 0
            ]);

            //Grupo B - Turno Tarde
            Grupo::create([
                'curso_id' => $curso->id,
                'periodo_id' => $periodo->id,
                //'docente_id' => null //Sin docente por ahora
                'letra' => 'B',
                'turno' => 'tarde',
                'cupos_maximos' => 30,
                'matriculados_actuales' => 0
            ]);
        }
    }
}
