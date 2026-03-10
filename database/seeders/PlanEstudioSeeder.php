<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PlanEstudio;

class PlanEstudioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PlanEstudio::create([
            'nombre' => 'Plan de Estudios 2025',
            'anio_inicio' => 2025,
            'anio_fin' => null,
            'esta_activo' => true
        ]);
    }
}
