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
        Schema::create('payment_concepts', function (Blueprint $table) {
            $table->id();
            $table->integer('order');
            $table->string('description');
            $table->double('minimum_amount');
            $table->integer('type')->default(0); // 0 = others; 1 = inscriptions; 2 = simulacrums;
            $table->boolean('state')->default(1);
            $table->boolean('change_status')->default(0);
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
        Schema::dropIfExists('payment_concepts');
    }
};
