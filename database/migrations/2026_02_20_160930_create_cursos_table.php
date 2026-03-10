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
        Schema::create('cursos', function (Blueprint $table) {
            $table->id();
            //-------------------
            $table->string('codigo')->unique();
            $table->string('nombre');
            $table->integer('creditos');
            $table->integer('horas_teoricas');
            $table->integer('horas_practicas');
            $table->integer('ciclo');
            $table->boolean('es_electivo')->default(false);
            $table->string('ruta_electiva')->nullable();
            $table-> foreignId('plan_estudios_id')->constrained('planes_estudios')->cascadeOnDelete();
            //-------------------
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cursos');
    }
};
