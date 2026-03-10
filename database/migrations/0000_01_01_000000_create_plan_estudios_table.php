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
        Schema::create('planes_estudios', function (Blueprint $table) {
            $table->id();
            //-------------------
            $table->string('nombre'); //ejem: plan de estudios 2018
            $table->integer('anio_inicio');
            $table->integer('anio_fin')->nullable();
            $table->boolean('esta_activo')->default(true);
            //-------------------
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plan_estudios');
    }
};
