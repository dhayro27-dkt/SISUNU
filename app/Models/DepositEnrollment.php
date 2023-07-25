<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;

class DepositEnrollment extends Model implements Auditable
{
    use SoftDeletes;

    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $table = 'deposit_enrollment';
    protected $fillable = ['deposit_id', 'enrollment_id', 'reason'];
}
