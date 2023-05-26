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
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->char('code', 7)->unique();
            $table->string('name');
            $table->string('state')->default(1);
            $table->string('level');
            $table->double('latitude');
            $table->double('longitude');
            $table->foreignId('school_type_id')->constrained();
            $table->foreignId('ubigeo_id')->constrained();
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
        Schema::dropIfExists('schools');
    }
};
