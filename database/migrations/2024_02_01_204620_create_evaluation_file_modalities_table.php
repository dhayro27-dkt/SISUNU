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
        Schema::create('evaluation_file_modalities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_file_id')->nullable()->constrained();
            $table->foreignId('convocatory_modality_id')->constrained();
            $table->boolean('state_evaluation')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluation_file_modalities');
    }
};
