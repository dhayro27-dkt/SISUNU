<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('final_scores', function (Blueprint $table) {
            $table->id();
            $table->integer('number_constancy')->nullable();
            $table->text('final_score_value');
            $table->integer('order_merit_general');
            $table->integer('order_merit_career');
            $table->integer('order_merit_area');
            $table->string('academic_semester', 20);
            $table->integer('state_evaluation'); //1 => Ingreso - 2 => No ingreso - 3 => NSP
            $table->integer('state_regulation'); //0 => Posible abandono, 1 => Ingreso - 2 => No ingreso - 3 => Renunció - 4 => Abandonó - 5 => No se matriculó - 6 => Anulado
            $table->text('reason')->nullable();
            $table->string('file')->nullable();
            $table->foreignId('convocatory_modality_id')->constrained();
            $table->foreignId('enrollment_id')->unique()->nullable()->constrained();
            $table->foreignId('cepreunu_enrollment_id')->unique()->nullable()->constrained();
            $table->bigInteger('not_enrollment_id')->unsigned()->nullable();
            $table->foreign('not_enrollment_id')->references('id')->on('final_scores');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('final_scores');
    }
};
