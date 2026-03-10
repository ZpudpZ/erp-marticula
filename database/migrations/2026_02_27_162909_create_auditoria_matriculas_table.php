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
        Schema::create('auditorias_matriculas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('matricula_id')->constrained('matriculas')->onDelete('cascade');
            $table->foreignId('responsable_id')->constrained('users'); //Quien hizo el cambio
            $table->foreignId('grupo_id')->nullable()->constrained('grupos'); //Que grupo afecto

            $table->enum('accion', ['inscripcion', 'retiro_curso', 'cambio_grupo', 'rectificacion']);
            $table->text('motivo')->nullable(); //Motivo del cambio

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auditorias_matriculas');
    }
};
