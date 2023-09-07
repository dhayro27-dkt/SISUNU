<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;
use Ramsey\Uuid\Uuid;

class Enrollment extends Model implements Auditable
{
    use SoftDeletes;
    use \OwenIt\Auditing\Auditable;
    
    use HasFactory;

    const WITHDRAWN = 0; // RETIRADO
    const PENDING = 1; // PENDIENTE
    const IN_PROGRESS = 2; // EN PROGRESO
    const COMPLETED = 3; // COMPLETADO

    protected $fillable = ['code', 'exam_code', 'convocatory_modality_id', 'convocatory_modality_place_id', 'convocatory_modality_vacancy_id', 'payment_type_id',
        'other_modality_id', 'preparation', 'university', 'university_type', 'cycle', 'inscription_type', 'file', 'studied_university', 'updated_photo', 'state', 
        'description', 'state_evaluation', 'withdrawal_reason', 'withdrawal_datetime', 'person_id',
        // 'user_id', 'percentage'
    ];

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

    public function desks() {
        return $this->hasMany(Desk::class);
    }

    public function person(){
        return $this->belongsTo(Person::class);
    }

    public function convocatory_modality(){
        return $this->belongsTo(ConvocatoryModality::class);
    }

    public function convocatory_modality_place(){
        return $this->belongsTo(ConvocatoryModalityPlace::class);
    }

    public function convocatory_modality_vacancy(){
        return $this->belongsTo(ConvocatoryModalityVacancy::class);
    }

    public function payment_type(){
        return $this->belongsTo(PaymentType::class);
    }

    public function other_modality(){
        return $this->belongsTo(Modality::class);
    }

    public function deposits(){
        return $this->belongsToMany(Deposit::class, 'deposit_enrollment')
                    ->whereNull('deposit_enrollment.deleted_at');
    }

    public function requirements(){
        return $this->belongsToMany(Requirement::class, 'enrollment_requirements');
    }

    public function scores(){
        return $this->hasMany(Score::class);
    }

    public function final_score(){
        return $this->hasOne(FinalScore::class);
    }
}
