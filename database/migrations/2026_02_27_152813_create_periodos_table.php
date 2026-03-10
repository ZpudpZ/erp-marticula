<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('periodos', function (Blueprint $table) {
            $table->id();
            //-------------------
            $table->string('nombre')->unique(); //ejemplo: 2026-1, 2026-2, 2027-1, etc.
            $table->date('fecha_inicio'); //Inicio de clases
            $table->date('fecha_fin');
            $table->date('fecha_inicio_matricula')->nullable();
            $table->date('fecha_fin_matricula')->nullable();
            $table->dateTime('inicio_edicion')->nullable();
            $table->dateTime('fin_edicion')->nullable();
            $table->enum('tipo', ['regular', 'vacacional'])->default('regular');
            $table->enum('estado', ['activo', 'cerrado'])->default('activo');
            //-------------------
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periodos');
    }
};
