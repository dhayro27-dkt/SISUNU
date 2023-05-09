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
        Schema::create('simulacrum_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('career_id')->constrained();
            $table->unsignedBigInteger('simulacrum_id');
            $table->unsignedBigInteger('place_id');
            $table->foreign(['simulacrum_id', 'place_id'], 'fk_psid')->references(['simulacrum_id', 'place_id'])->on('simulacrum_place');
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
        Schema::dropIfExists('simulacrum_enrollments');
    }
};
