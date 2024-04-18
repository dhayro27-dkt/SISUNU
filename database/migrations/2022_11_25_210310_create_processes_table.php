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
        Schema::create('processes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('year_study');
            $table->datetime('start_date');
            $table->datetime('end_date');
            $table->boolean('redistributed_vacants')->default(0);
            $table->string('name_resolution_vacants', 50)->nullable();
            $table->string('path_resolution_vacants')->nullable();
            $table->foreignId('competence_model_id')->constrained();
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
        Schema::dropIfExists('processes');
    }
};
