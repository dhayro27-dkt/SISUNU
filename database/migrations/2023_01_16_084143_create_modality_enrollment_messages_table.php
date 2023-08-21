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
        Schema::create('modality_enrollment_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('modality_id')->constrained();
            $table->text('presentation');
            $table->text('closing');
            $table->boolean('enrollment_form')->default(0);
            $table->boolean('prospect')->default(0);
            $table->boolean('sketch')->default(0); //croquis
            $table->enum('type',['successful', 'observation', 'room', 'result'])->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modality_enrollment_messages');
    }
};
