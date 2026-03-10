<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Models\PlanEstudio;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plan = PlanEstudio::first();
        $planId = $plan ? $plan->id : 1;
        User::create([
            'name' => 'Admin Sistema',
            'email' => 'admin@unap.edu.pe',
            'password' => Hash::make('password'),
            'rol' => 'admin',
            'estado_academico' => 'ninguno',
        ]);

        User::create([
            'name' => 'Asistente Sistema',
            'email' => 'asistente@unap.edu.pe',
            'password' => Hash::make('password'),
            'rol' => 'asistente',
            'estado_academico' => 'ninguno',
        ]);

        User::create([
            'name' => 'Estudiante Invicto',
            'email' => 'estudiante@est.unap.edu.pe',
            'password' => Hash::make('password'),
            'rol' => 'estudiante',
            'estado_academico' => 'invicto',
            'cohorte' => 2025,
            'plan_estudios_id' => $planId
        ]);
    }
}
