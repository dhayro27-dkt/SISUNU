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
        Schema::create('convocatories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
            $table->string('factor_item', 10);
            $table->string('automatic_item', 10);
            $table->datetime('start_date');
            $table->datetime('end_date');
            $table->datetime('cepreunu_start_date')->nullable();
            $table->datetime('cepreunu_end_date')->nullable();
            $table->string('name_resolution_vacants', 50)->nullable();
            $table->string('path_resolution_vacants')->nullable();
            $table->string('name_resolution_cronogram', 50)->nullable();
            $table->string('path_resolution_cronogram')->nullable();
            $table->string('name_resolution_prospect', 50)->nullable();
            $table->string('path_resolution_prospect')->nullable();
            $table->foreignId('process_id')->constrained();
            $table->foreignId('convocatory_id')->nullable()->constrained(); //en caso de que los postulantes de convocatoria anterior paguen menos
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
        Schema::dropIfExists('convocatories');
    }
};
