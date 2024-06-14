<?php

use App\Models\CepreunuEnrollment;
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
        Schema::create('cepreunu_enrollments', function (Blueprint $table) {
            $table->id();
            $table->char('exam_code', 8);
            $table->string('code')->unique();
            $table->foreignId('convocatory_modality_place_id')->constrained();
            $table->foreignId('convocatory_modality_vacancy_id')->constrained();
            $table->boolean('state')->default(CepreunuEnrollment::INSCRITO);
            $table->string('description')->nullable();
            $table->integer('state_evaluation')->default(CepreunuEnrollment::ELIGIBLE);
            $table->text('withdrawal_reason')->nullable();
            $table->timestamp('withdrawal_datetime')->nullable();
            $table->foreignId('student_id')->constrained();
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
        Schema::dropIfExists('cepreunu_enrollments');
    }
};
