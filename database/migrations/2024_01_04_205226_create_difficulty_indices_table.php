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
        Schema::create('difficulty_indices', function (Blueprint $table) {
            $table->id();
            $table->integer('question_number');
            $table->integer('total_enrollments');
            $table->integer('correct_enrollments');
            $table->double('difficulty_index_value');
            $table->foreignId('area_id')->references('area_id')->on('area_course');
            $table->foreignId('course_id')->references('course_id')->on('area_course');
            $table->foreignId('exam_id')->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('difficulty_indices');
    }
};
