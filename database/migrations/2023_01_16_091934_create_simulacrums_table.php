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
        Schema::create('simulacrums', function (Blueprint $table) {
            $table->id();
            $table->string('description');
            $table->date('exam_date');
            $table->integer('beneficiaries');
            $table->double('amount');
            $table->foreignId('evaluation_formula_id')->constrained();
            $table->foreignId('convocatory_id')->constrained();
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
        Schema::dropIfExists('simulacrums');
    }
};
