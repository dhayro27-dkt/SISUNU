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
        Schema::create('evaluation_competences', function (Blueprint $table) {
            $table->id();
            $table->integer('total');
            $table->integer('correct_question');
            $table->integer('incorrect_question');
            $table->integer('blank_question');
            $table->string('performance_level', 10);
            $table->decimal('percentage', 5, 2);
            $table->foreignId('competence_id')->constrained();
            $table->foreignId('final_score_id')->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluation_competences');
    }
};
