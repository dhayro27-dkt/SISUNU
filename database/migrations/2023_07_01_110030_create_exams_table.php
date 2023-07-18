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
            $table->string('name');
            $table->foreignId('convocatory_id')->constrained();
            $table->foreignId('place_id')->constrained();
            $table->string('exact_location');
            $table->date('exam_date');
            $table->time('entry_start_time');
            $table->time('entry_end_time');
            $table->double('correct_score');
            $table->double('incorrect_score');
            $table->double('blank_score');
            $table->enum('exam_type', ['admission', 'cepreunu', 'simulacrum']);
            $table->string('support_file');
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
