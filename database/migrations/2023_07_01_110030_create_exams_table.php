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
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->string('description');
            $table->foreignId('convocatory_id')->constrained();
            $table->unsignedBigInteger('exam_place_id');
            $table->foreign('exam_place_id')->references('id')->on('places');
            $table->string('exact_location');
            $table->date('exam_date');
            $table->time('exam_start_time');
            $table->time('exam_end_time');
            $table->time('entry_start_time');
            $table->time('entry_end_time');
            $table->double('correct_score');
            $table->double('incorrect_score');
            $table->double('blank_score');
            $table->double('total_questions');
            $table->integer('academic_aptitude');
            $table->enum('type', ['admission', 'cepreunu', 'simulacrum']);
            $table->boolean('state')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
