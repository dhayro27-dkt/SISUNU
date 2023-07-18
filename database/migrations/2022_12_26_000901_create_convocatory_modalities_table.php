<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('convocatory_modalities', function (Blueprint $table) {
            $table->id();
            $table->date('exam_date'); //fecha de examen
            $table->integer('goal'); //meta trazada
            $table->integer('min_year_graduation'); // fecha de regularización de documentos
            $table->integer('max_year_graduation'); // fecha de regularización de documentos
            $table->datetime('start_date_documents'); // fecha de regularización de documentos
            $table->datetime('end_date_documents'); // fecha de entrega de constancias
            $table->datetime('start_date_constancies'); // fecha de regularización de documentos
            $table->datetime('end_date_constancies'); // fecha de entrega de constancias
            $table->integer('order');
            $table->foreignId('evaluation_formula_id')->constrained(); // formula de evaluación
            $table->foreignId('convocatory_id')->constrained();
            $table->foreignId('modality_id')->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('convocatory_modalities');
    }
};
