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
        Schema::create('curso_prerrequisito', function (Blueprint $table) {
            $table->id();
            //-------------------
                //El curso que quiero tomar
            $table->foreignId('curso_id')->constrained('cursos')->cascadeOnDelete();
                //El curso que es prerrequisito
            $table->foreignId('prerrequisito_id')->constrained('cursos')->cascadeOnDelete();
            //-------------------
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('curso_prerrequisito');
    }
};
