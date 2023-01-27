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
        Schema::create('convocatory_modality_vacancies', function (Blueprint $table) {
            $table->id();
            $table->integer('total');
            $table->integer('available')->default(0); //disponible
            $table->integer('cover')->default(0); //cubierta
            $table->integer('tie')->default(0); //empate
            $table->foreignId('convocatory_modality_id')->constrained();
            $table->foreignId('headquarter_id')->references('headquarter_id')->on('career_headquarter');
            $table->foreignId('career_id')->references('career_id')->on('career_headquarter');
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
        Schema::dropIfExists('convocatory_modality_vacancies');
    }
};
