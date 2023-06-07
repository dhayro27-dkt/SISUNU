<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SimulacrumEnrollmentRequirement extends Model
{
    use HasFactory;

    protected $fillable = ['file', 'checked', 'description', 'simulacrum_enrollment_id', 'requirement_id'];
}
