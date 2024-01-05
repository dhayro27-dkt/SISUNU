<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class AreaCourse extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $table = 'area_course';

    protected $fillable = ['range_questions', 'state', 'area_id', 'course_id'];

    protected $appends = ['range'];

    public function getRangeAttribute()
    {
        list($init, $end) = explode('-', $this->attributes['range_questions']);

        return [$init, $end];
    }
}
