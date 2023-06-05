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
            $table->char('exam_code', 8);
            $table->foreignId('career_id')->constrained();
            $table->foreignId('simulacrum_place_id')->constrained();
            $table->boolean('state')->default(1);
            $table->string('description');
            $table->softDeletes();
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
