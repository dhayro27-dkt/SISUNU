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
        Schema::create('amount_payment_concepts', function (Blueprint $table) {
            $table->id();
            $table->integer('order');
            $table->string('description')->nullable();
            $table->double('amount');
            $table->foreignId('payment_concept_id')->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('amount_payment_concepts');
    }
};
