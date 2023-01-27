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
        Schema::create('modality_payment_type', function (Blueprint $table) {
            $table->primary(['modality_id', 'payment_type_id']);
            $table->foreignId('modality_id')->constrained();
            $table->foreignId('payment_type_id')->constrained();
            $table->integer('order');
            $table->double('amount');
            $table->boolean('exists_amount_by_registered')->default(0); //existe nuevo monto para usuarios registrados en convocatoria pasada?
            $table->double('amount_by_registered');
            $table->boolean('check_out')->default(0); //verificar en base de datos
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
        Schema::dropIfExists('modality_payment_type');
    }
};
