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
        Schema::create('simulacrum_final_scores', function (Blueprint $table) {
            $table->id();
            $table->text('final_score_value');
            $table->integer('order_merit_general');
            $table->integer('state_evaluation'); //1 => Ingreso - 2 => No ingreso - 3 => NSP
            $table->foreignId('simulacrum_id')->constrained();
            $table->foreignId('simulacrum_enrollment_id')->unique()->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('simulacrum_final_scores');
    }
};
