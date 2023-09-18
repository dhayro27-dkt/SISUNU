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
        Schema::create('desks', function (Blueprint $table) {
            $table->id();
            $table->string('number');
            $table->foreignId('classroom_id')->constrained();
            $table->foreignId('enrollment_id')->nullable()->constrained();
            $table->foreignId('cepreunu_enrollment_id')->nullable()->constrained();
            $table->foreignId('simulacrum_enrollment_id')->nullable()->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('desks');
    }
};
