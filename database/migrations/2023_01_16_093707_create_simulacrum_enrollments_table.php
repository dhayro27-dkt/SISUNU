<?php

use App\Models\SimulacrumEnrollment;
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
        Schema::create('simulacrum_enrollments', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->char('exam_code', 8);
            $table->foreignId('participant_id')->constrained();
            $table->foreignId('career_id')->constrained();
            $table->foreignId('simulacrum_place_id')->constrained();
            $table->integer('inscription_type'); // 1: presencial, 2: virtual
            $table->string('description')->nullable();
            $table->boolean('state')->default(1);
            $table->integer('state_evaluation')->default(SimulacrumEnrollment::ELIGIBLE);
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
        Schema::dropIfExists('simulacrum_enrollments');
    }
};
