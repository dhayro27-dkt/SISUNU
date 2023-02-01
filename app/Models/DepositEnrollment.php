<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepositEnrollment extends Model
{
    use HasFactory;

    protected $table = 'deposit_enrollment';
    protected $fillable = ['deposit_id', 'enrollment_id', 'state', 'observation'];
}
