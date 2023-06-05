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
        Schema::create('simulacrum_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requirement_id')->constrained();
            $table->foreignId('simulacrum_id')->constrained();
            $table->integer('required_registration'); // 1->PRESENCIAL / 2->VIRTUAL / 3->PRESENCIAL Y VIRTUAL // 0->N.A.
            $table->boolean('mandatory')->default(0); //obligatorio
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('simulacrum_requirements');
    }
};
