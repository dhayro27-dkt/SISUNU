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
        Schema::create('certificate_modalities', function (Blueprint $table) {
            $table->id();
            $table->boolean('signature_president');
            $table->boolean('signature_member_one');
            $table->boolean('signature_member_two');
            $table->integer('graduation_year_first')->nullable();
            $table->date('date_expiry_first')->nullable();
            $table->integer('graduation_year_second')->nullable();
            $table->date('date_expiry_second')->nullable();
            $table->unsignedBigInteger('reservation_certificate_id')->nullable()->index();
            $table->foreignId('entrance_certificate_id')->constrained();
            $table->foreignId('convocatory_modality_id')->unique()->constrained();
            $table->timestamps();

            $table->foreign('reservation_certificate_id')->references('id')->on('entrance_certificates');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificate_modalities');
    }
};
