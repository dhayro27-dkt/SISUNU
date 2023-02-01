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
        Schema::create('modality_requirement', function (Blueprint $table) {
            $table->primary(['modality_id', 'requirement_id']);
            $table->foreignId('modality_id')->constrained();
            $table->foreignId('requirement_id')->constrained();
            $table->integer('order');
            $table->integer('required_registration')->default(0); // 1->PRESENCIAL / 2->VIRTUAL / 3->PRESENCIAL Y VIRTUAL // 0->N.A.
            $table->boolean('mandatory')->default(0); //obligatorio
            $table->boolean('state')->default(1);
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
        Schema::dropIfExists('modality_requirement');
    }
};
