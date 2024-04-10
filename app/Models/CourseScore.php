<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'range_scores',
        'score_value',
        'correct_score_total', 
        'incorrect_score_total', 
        'blank_score_total', 
        'exam_id', 
        'area_id', 
        'course_id', 
        'enrollment_id', 
        'cepreunu_enrollment_id',
        'simulacrum_enrollment_id',
        'evaluation_variable_id', 
    ];

    public function evaluation_variable(){
        return $this->belongsTo(EvaluationVariable::class);
    }

    protected $casts = ['range_scores' => 'array'];
}
