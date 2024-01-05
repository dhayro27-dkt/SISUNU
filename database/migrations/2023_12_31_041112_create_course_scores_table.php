<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('course_scores', function (Blueprint $table) {
            $table->id();
            $table->json('range_scores');
            $table->integer('score_value');
            $table->integer('correct_score_total');
            $table->integer('incorrect_score_total');
            $table->integer('blank_score_total');
            $table->foreignId('exam_id')->constrained();
            $table->foreignId('area_id')->references('area_id')->on('area_course');
            $table->foreignId('course_id')->references('course_id')->on('area_course');
            $table->foreignId('enrollment_id')->nullable()->constrained();
            $table->foreignId('cepreunu_enrollment_id')->nullable()->constrained();
            $table->foreignId('simulacrum_enrollment_id')->nullable()->constrained();
            $table->foreignId('evaluation_variable_id')->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_scores');
    }
};
