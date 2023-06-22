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
        Schema::create('alternatives', function (Blueprint $table) {
            $table->id();
            $table->string('choice');
            $table->integer('order');
            $table->set('mode', ['admission', 'cepreunu', 'simulacrum']);
            $table->boolean('state')->default(1);
            $table->bigInteger('other_question_id')->unsigned()->nullable();
            $table->foreign('other_question_id')->references('id')->on('questions');
            $table->foreignId('question_id')->constrained();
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
        Schema::dropIfExists('alternatives');
    }
};
