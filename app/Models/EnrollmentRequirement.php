<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnrollmentRequirement extends Model
{
    use HasFactory;

    protected $fillable = ['file', 'checked', 'description', 'enrollment_id', 'requirement_id'];
}
