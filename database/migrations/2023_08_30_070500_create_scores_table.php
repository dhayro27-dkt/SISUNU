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
        Schema::create('scores', function (Blueprint $table) {
            $table->id();
            $table->text('correct_score_total');
            $table->text('incorrect_score_total');
            $table->text('blank_score_total');
            $table->text('academic_aptitude_value');
            $table->text('score_value');
            $table->foreignId('evaluation_variable_id')->constrained();
            $table->foreignId('enrollment_id')->nullable()->constrained();
            $table->foreignId('cepreunu_enrollment_id')->nullable()->constrained();
            $table->foreignId('simulacrum_enrollment_id')->nullable()->constrained();
            $table->foreignId('exam_id')->nullable()->constrained();
            $table->foreignId('evaluation_file_id')->nullable()->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scores');
    }
};
