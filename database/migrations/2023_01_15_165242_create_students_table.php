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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->boolean('disabling_condition');
            $table->foreignId('disability_id')->nullable()->constrained();//discapacidad
            $table->string('cellphone', 15);
            $table->string('phone', 15)->nullable();
            $table->string('email');
            $table->unsignedBigInteger('ubigeo_address_id');
            $table->foreign('ubigeo_address_id')->references('id')->on('ubigeos');
            $table->string('address');
            $table->integer('graduation_year');
            $table->unsignedBigInteger('country_school_id');
            $table->foreign('country_school_id')->references('id')->on('countries');
            $table->foreignId('school_id')->nullable()->constrained();
            $table->foreignId('school_type_id')->nullable()->constrained();
            $table->string('school_name');
            $table->integer('post_unu')->nullable();
            $table->integer('post_others')->nullable();
            $table->string('photo_src')->nullable();
            $table->foreignId('person_id')->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
