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
        Schema::create('area_course', function (Blueprint $table) {
            $table->primary(['area_id', 'course_id']);
            $table->foreignId('area_id')->constrained();
            $table->foreignId('course_id')->constrained();
            $table->string('range_questions');
            $table->boolean('state')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('area_course');
    }
};
