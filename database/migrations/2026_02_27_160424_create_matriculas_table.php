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
        Schema::create('matriculas', function (Blueprint $table) {
            $table->id();
            //-------------------
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('periodo_id')->constrained('periodos')->onDelete('restrict');

            $table->integer('total_creditos')->default(0); //tope 24
            $table->enum('estado', ['borrador', 'confirmada', 'observada'])->default('borrador');
            //-------------------
            $table->timestamps();
            $table->unique(['user_id', 'periodo_id']); //Un estudiante solo puede tener una matrícula por periodo
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matriculas');
    }
};
