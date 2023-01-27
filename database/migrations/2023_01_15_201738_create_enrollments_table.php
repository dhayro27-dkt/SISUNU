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
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->integer('age');
            $table->unsignedBigInteger('headquarter_id');
            $table->unsignedBigInteger('career_id');
            $table->foreign(['headquarter_id', 'career_id'], 'fk_chid')->references(['headquarter_id','career_id'])->on('career_headquarter');
            $table->foreignId('payment_type_id')->constrained();
            $table->foreignId('convocatory_modality_place_id')->constrained();
            $table->unsignedBigInteger('other_modality_id');
            $table->foreign('other_modality_id')->references('id')->on('modalities');
            $table->boolean('work'); //¿trabaja?
            $table->string('preparation', 50);
            $table->string('university', 100);
            $table->string('university_type', 100);
            $table->string('cycle');
            $table->boolean('state')->default(1);
            $table->string('description');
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
        Schema::dropIfExists('enrollments');
    }
};
