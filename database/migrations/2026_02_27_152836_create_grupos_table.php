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
        Schema::create('grupos', function (Blueprint $table) {
            $table->id();
            //-------------------
            $table->foreignId('curso_id')->constrained('cursos')->onDelete('restrict');
            $table->foreignId('periodo_id')->constrained('periodos')->onDelete('restrict');
            $table->foreignId('docente_id')->nullable()->constrained('users')->nullOnDelete();

            $table->string('letra', 2); //A, B, C, D
            $table->enum('turno', ['mañana', 'tarde']);
            $table->integer('cupos_maximos')->default(30);
            $table->integer('matriculados_actuales')->default(0);
            //-------------------
            $table->timestamps();
            $table->unique(['curso_id', 'periodo_id', 'letra']); //Un curso solo puede tener una letra por periodo
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grupos');
    }
};
