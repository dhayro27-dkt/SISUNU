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
        Schema::create('collection_details', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name', 30)->nullable(); //nombre de cliente
            $table->string('references', 48); //referencia
            $table->double('source_amount'); //monto de origen
            $table->double('amount_deposited'); //monto depositado
            $table->double('delinquent_amount'); //importe de mora
            $table->char('payment_office', 4); //oficina donde realizó el pago
            $table->char('movement_number', 6); //número de movimiento
            $table->date('payment_date'); //fecha de pago
            $table->string('value_type', 30); // tipo de valor
            $table->string('input_channel', 40); //canal de entrada
            $table->string('data_details', 155)->index(); //datos del recaudo
            $table->string('observation')->nullable();
            $table->unsignedBigInteger('office_id');//Oficina
            $table->integer('state'); //|| 1: Disponible || 2: Utilizado || 3: Inhabilitado || 4: Duplicado
            $table->foreignId('account_id')->constrained();
            $table->foreignId('collection_id')->constrained(); //->onDelete('cascade');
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
        Schema::dropIfExists('collection_details');
    }
};
