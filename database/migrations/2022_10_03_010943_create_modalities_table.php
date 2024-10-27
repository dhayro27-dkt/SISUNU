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
        Schema::create('modalities', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10);
            $table->string('name');
            $table->string('abbreviature');
            $table->string('slug')->unique();
            $table->text('description');
            $table->boolean('is_reserve')->default(0);
            $table->boolean('automatic_registration')->default(0);
            $table->integer('university_origin')->default(0);
            $table->enum('type', ['admission', 'cepreunu'])->default('admission')->index();
            $table->boolean('state')->default(1);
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
        Schema::dropIfExists('modalities');
    }
};
