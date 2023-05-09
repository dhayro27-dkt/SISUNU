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
        Schema::create('cepreunu_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('convocatory_modality_place_id')->constrained();
            $table->foreignId('convocatory_modality_vacancy_id')->constrained();
            $table->boolean('state')->default(1);
            $table->string('description')->nullable();
            $table->foreignId('person_id')->constrained();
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
        Schema::dropIfExists('cepreunu_enrollments');
    }
};
