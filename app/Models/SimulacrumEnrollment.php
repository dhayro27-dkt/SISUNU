<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;
use Ramsey\Uuid\Uuid;

class SimulacrumEnrollment extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    use SoftDeletes;

    protected $fillable = ['code', 'exam_code', 'person_id', 'career_id', 'simulacrum_place_id', 'state', 'description'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($enrollment) {
            $enrollment->code = self::generateUniqueSecretCode();
        });
    }

    private static function generateUniqueSecretCode()
    {
        return Uuid::uuid4()->toString();
    }

    public function person(){
        return $this->belongsTo(Person::class);
    }

    public function simulacrum_place(){
        return $this->belongsTo(SimulacrumPlace::class);
    }

    public function career(){
        return $this->belongsTo(Career::class);
    }

    public function deposits(){
        return $this->belongsToMany(Deposit::class, 'deposit_simulacrum_enrollments')
                    ->whereNull('deposit_simulacrum_enrollments.deleted_at');
    }

    public function requirements(){
        return $this->belongsToMany(Requirement::class, 'simulacrum_enrollment_requirements', 'simulacrum_enrollment_id', 'requirement_id');
    }
}
