<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DepositSimulacrumEnrollment extends Model
{
    use SoftDeletes;

    use HasFactory;

    protected $fillable = ['deposit_id', 'simulacrum_enrollment_id', 'reason'];
}
