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
        Schema::create('deposit_simulacrum', function (Blueprint $table) {
            $table->primary(['deposit_id', 'simulacrum_id']);
            $table->foreignId('deposit_id')->constrained();
            $table->foreignId('simulacrum_id')->constrained();
            $table->boolean('state')->default(1);
            $table->string('obvervation')->nullable();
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
        Schema::dropIfExists('deposit_simulacrum');
    }
};
