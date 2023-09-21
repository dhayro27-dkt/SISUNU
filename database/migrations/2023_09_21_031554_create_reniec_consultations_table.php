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
        Schema::create('reniec_consultations', function (Blueprint $table) {
            $table->id();
            $table->char('dni', 8)->unique()->index();
            $table->string('first_surname', 100);
            $table->string('second_surname', 100);
            $table->string('name', 100);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reniec_consultations');
    }
};
