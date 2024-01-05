<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    use HasFactory;

    protected $fillable = [
        'correct_score_total', 
        'incorrect_score_total', 
        'blank_score_total', 
        'academic_aptitude_value', 
        'score_value', 
        'evaluation_variable_id', 
        'enrollment_id', 
        'cepreunu_enrollment_id', 
        'simulacrum_enrollment_id', 
        'exam_id'];

    protected function correctScoreTotal(): Attribute
    {
        return Attribute::make(get: fn ($value) => decrypt($value));
    }

    protected function incorrectScoreTotal(): Attribute
    {
        return Attribute::make(get: fn ($value) => decrypt($value));
    }

    protected function blankScoreTotal(): Attribute
    {
        return Attribute::make(get: fn ($value) => decrypt($value));
    }

    protected function academicAptitudeValue(): Attribute
    {
        return Attribute::make(get: fn ($value) => decrypt($value));
    }

    protected function scoreValue(): Attribute
    {
        return Attribute::make(get: fn ($value) => decrypt($value));
    }

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function cepreunu_enrollment()
    {
        return $this->belongsTo(CepreunuEnrollment::class);
    }

    public function simulacrum_enrollment()
    {
        return $this->belongsTo(SimulacrumEnrollment::class);
    }

    public function evaluation_variable()
    {
        return $this->belongsTo(EvaluationVariable::class);
    }
}
