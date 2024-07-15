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
        Schema::create('collections', function (Blueprint $table) {
            $table->id();
            $table->string('description');
            $table->char('ruc', 11);
            $table->char('class_code', 3);
            $table->char('type_currency', 3);
            $table->date('date_process');
            $table->char('collection_account', 18);
            $table->char('data_headboard', 45);
            $table->integer('total_records')->nullable(); //registros totales
            $table->double('total_payments')->nullable();
            $table->double('total_deposits')->nullable();
            $table->double('total_arrears')->nullable();
            $table->char('data_totals', 56)->nullable();
            $table->string('file_url')->nullable();
            $table->integer('total_validated')->nullable(); //total validados
            $table->unsignedBigInteger('office_id');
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
        Schema::dropIfExists('collections');
    }
};
