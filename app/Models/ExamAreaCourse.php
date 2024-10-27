<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class ExamAreaCourse extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $table = 'exam_area_course';

    protected $fillable = ['exam_id', 'area_id', 'course_id', 'range_questions'];

    protected $appends = ['range', 'total'];

    public function getRangeAttribute()
    {
        list($init, $end) = explode('-', $this->attributes['range_questions']);

        return [$init, $end];
    }

    public function getTotalAttribute()
    {
        list($init, $end) = explode('-', $this->attributes['range_questions']);

        return $end - $init + 1;
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
