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
        Schema::create('exam_area_course', function (Blueprint $table) {
            $table->primary(['exam_id', 'area_id', 'course_id']);
            $table->foreignId('exam_id')->constrained();
            $table->foreignId('area_id')->constrained();
            $table->foreignId('course_id')->constrained();
            $table->string('range_questions');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_area_courses');
    }
};
