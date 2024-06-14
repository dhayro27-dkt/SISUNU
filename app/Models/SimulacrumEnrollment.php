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

    const ELIGIBLE = 1; // APTO
    const WITHDRAWN = 2; // RETIRADO
    const NOELIGIBLE = 3; // NO-APTO

    const ABANDONO = 0;
    const INSCRITO = 1;

    protected $fillable = ['code', 'exam_code', 'participant_id', 'career_id', 'simulacrum_place_id', 'state', 'description', 'state_evaluation', 'withdrawal_reason', 'withdrawal_datetime'];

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

    public function participant(){
        return $this->belongsTo(Participant::class);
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

    public function scores(){
        return $this->hasMany(Score::class, 'simulacrum_enrollment_id');
    }

    public function simulacrum_final_score(){
        return $this->hasOne(SimulacrumFinalScore::class);
    }
}
