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
        Schema::create('factors', function (Blueprint $table) {
            $table->id();
            $table->integer('vacancy_total'); //vacante total sin factor
            $table->integer('vacancy_available'); //vacante disponible sin factor
            $table->integer('vacancy_cover'); //vacante cubierta sin factor
            $table->integer('vacancy_tie'); //vacante empate sin factor
            $table->boolean('apply_factor'); //0 -> false, 1 -> true
            $table->text('max_score'); //puntaje máximo
            $table->text('factor_value'); //valor del puntaje
            $table->foreignId('convocatory_modality_vacancy_id')->unique()->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factors');
    }
};
