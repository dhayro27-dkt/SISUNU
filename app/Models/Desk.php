<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Desk extends Model
{
    use HasFactory;

    protected $fillable = ['number', 'classroom_id', 'simulacrum_enrollment_id', 'cepreunu_enrollment_id', 'enrollment_id'];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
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
}
