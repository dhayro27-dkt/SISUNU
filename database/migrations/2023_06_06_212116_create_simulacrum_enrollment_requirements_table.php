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
        Schema::create('simulacrum_enrollment_requirements', function (Blueprint $table) {
            $table->id( );
            $table->string('file');
            $table->boolean('checked')->default(0);
            $table->string('description')->nullable();
            $table->foreignId('simulacrum_enrollment_id')->constrained()->name('seId_fk');
            $table->foreignId('requirement_id')->constrained()->name('rId_id_fk');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('simulacrum_enrollment_requirements');
    }
};
