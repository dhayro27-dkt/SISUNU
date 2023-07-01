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
        Schema::create('career_headquarter', function (Blueprint $table) {
            $table->primary(['career_id', 'headquarter_id']);
            $table->foreignId('career_id')->constrained();
            $table->foreignId('headquarter_id')->constrained();
            $table->string('code',10);
            $table->integer('order');
            $table->integer('minimum_score'); //puntaje minimo
            $table->boolean('state');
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
        Schema::dropIfExists('career_headquarter');
    }
};
