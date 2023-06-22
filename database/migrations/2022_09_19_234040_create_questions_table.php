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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->integer('order');
            $table->text('ask');
            $table->boolean('orientation')->nullable(); //orientation of alternative
            $table->boolean('type'); //type of question
            $table->boolean('type_alternative')->nullable(); //type of alternative
            $table->integer('inscription_type')->nullable(); // 1: presencial, 2: virtual, 3: presencial y virtual
            $table->set('mode', ['admission', 'cepreunu', 'simulacrum']);
            $table->integer('state');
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
        Schema::dropIfExists('questions');
    }
};
