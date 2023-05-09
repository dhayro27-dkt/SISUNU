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
        Schema::create('convocatory_modality_places', function (Blueprint $table) {
            $table->id();
            $table->date('start_date'); // fecha de inicio inscripcion
            $table->date('end_date'); // fecha de fin inscripcion
            $table->time('start_time');
            $table->time('end_time');
            $table->boolean('exists_extemporaneous'); // existe extemporaneo
            $table->date('start_date_extemporaneous')->nullable(); // fecha de inicio estemporaneo
            $table->date('end_date_extemporaneous')->nullable(); // fecha de fin extemporaneo
            $table->double('amount_extemporaneous')->nullable(); // monto adicional
            $table->integer('inscription_type')->nullable(); // 1: presencial, 2: virtual, 3: presencial y virtual
            $table->integer('access_type'); // tipo de acceso => 1: publico, 2: privado
            $table->string('inscription_url');
            $table->set('days', ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday']);
            $table->foreignId('convocatory_modality_id')->constrained();
            $table->foreignId('place_id')->constrained();
            $table->unsignedBigInteger('exam_place_id');
            $table->foreign('exam_place_id')->references('id')->on('places');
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
        Schema::dropIfExists('convocatory_modality_places');
    }
};
