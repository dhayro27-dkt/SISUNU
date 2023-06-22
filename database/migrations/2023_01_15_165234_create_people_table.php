<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('people', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_type_id')->constrained();
            $table->string('document_number', 12)->index();
            $table->boolean('only_one_lastname')->default(0);
            $table->string('first_surname', 100);
            $table->string('second_surname', 100);
            $table->string('name', 100);
            $table->string('civil_status', 100);
            $table->string('married_name')->nullable();
            $table->enum('gender', ['M', 'F']);
            $table->unsignedBigInteger('country_birth_id');
            $table->foreign('country_birth_id')->references('id')->on('countries');
            $table->foreignId('nationality_id')->constrained();
            $table->unsignedBigInteger('ubigeo_birth_id')->nullable();
            $table->foreign('ubigeo_birth_id')->references('id')->on('ubigeos');
            $table->date('birthdate');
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

            $table->string('mother_tongue');
            $table->string('ethnic_identity')->nullable();
            $table->foreignId('native_language_id')->nullable()->constrained();
            $table->foreignId('foreign_language_id')->nullable()->constrained();
            $table->string('photo_src')->nullable();
            $table->string('validated')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('people');
    }
};
