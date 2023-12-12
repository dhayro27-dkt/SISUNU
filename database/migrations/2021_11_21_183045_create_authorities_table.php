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
        Schema::create('authorities', function (Blueprint $table) {
            $table->id();
            $table->string('dni');
            $table->string('fullname');
            $table->string('cellphone');
            $table->enum('charge', ['director', 'president', 'member_one', 'member_two']);
            $table->string('job_description');
            $table->string('number_resolution');
            $table->string('resolution');
            $table->boolean('state')->default(1);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('authorities');
    }
};
