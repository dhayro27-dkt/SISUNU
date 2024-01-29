<?php

use App\Models\Deposit;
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
        Schema::create('deposits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_type_id')->constrained();
            $table->string('document_number', 12)->index();
            $table->date('payment_date');
            $table->string('movement_number', 10)->index();
            $table->double('amount_deposited');
            $table->integer('state')->default(Deposit::STATELESS); //1: AVAILABLE - disponible || 0: NOT_AVAILABLE - usado || 2: STATELESS - sin estado
            $table->text('observation')->nullable();
            $table->boolean('both_inscription')->default(0);
            $table->foreignId('payment_concept_id')->nullable()->constrained(); //si es null falta validar
            $table->foreignId('account_id')->constrained();
            $table->foreignId('collection_detail_id')->nullable()->constrained();
            $table->foreignId('user_id')->constrained();
            $table->unsignedBigInteger('deposit_id')->nullable();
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
        Schema::dropIfExists('deposits');
    }
};
