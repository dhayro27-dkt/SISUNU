<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DepositEnrollment extends Model
{
    use SoftDeletes;

    use HasFactory;

    protected $table = 'deposit_enrollment';
    protected $fillable = ['deposit_id', 'enrollment_id', 'reason'];
}
