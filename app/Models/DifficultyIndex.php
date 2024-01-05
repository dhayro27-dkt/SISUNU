<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DifficultyIndex extends Model
{
    use HasFactory;

    protected $fillable = ['question_number', 'total_enrollments', 'correct_enrollments', 'difficulty_index_value', 'area_id', 'course_id', 'exam_id'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}
