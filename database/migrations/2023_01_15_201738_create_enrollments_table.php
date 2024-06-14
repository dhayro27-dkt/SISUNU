<?php

use App\Models\Enrollment;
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
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->char('exam_code', 8);
            $table->string('code')->unique();
            $table->foreignId('convocatory_modality_id')->constrained();
            $table->foreignId('convocatory_modality_place_id')->constrained();
            $table->foreignId('convocatory_modality_vacancy_id')->constrained();
            $table->foreignId('payment_type_id')->constrained();
            $table->unsignedBigInteger('other_modality_id')->nullable();    
            $table->foreign('other_modality_id')->references('id')->on('modalities');
            $table->integer('studied_university');
            $table->string('preparation', 50);
            $table->string('university', 100)->nullable();
            $table->string('university_type', 100)->nullable();
            $table->string('cycle')->nullable();
            $table->integer('inscription_type'); // 1: presencial | 2: virtual
            $table->boolean('updated_photo')->default(0);
            $table->integer('state')->default(Enrollment::PREINSCRITO); // 1: Inscrito | 2: Pre Inscrito | 0: Renunció
            $table->string('description')->nullable();
            $table->string('file')->nullable();
            $table->foreignId('postulant_id')->constrained();
            $table->integer('state_evaluation')->default(Enrollment::ELIGIBLE);
            $table->text('withdrawal_reason')->nullable();
            $table->timestamp('withdrawal_datetime')->nullable();
            $table->softDeletes();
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
        Schema::dropIfExists('enrollments');
    }
};
