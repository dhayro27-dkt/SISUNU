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

    const INPERSON = 1;
    const VIRTUAL = 2;

    const ELIGIBLE = 1; // APTO
    const WITHDRAWN = 2; // RETIRADO
    const NOELIGIBLE = 3; // NO-APTO

    const RENUNCIO = 0;
    const INSCRITO = 1;
    const PREINSCRITO = 2;

    protected $fillable = ['code', 'exam_code', 'convocatory_modality_id', 'convocatory_modality_place_id', 'convocatory_modality_vacancy_id', 'payment_type_id',
        'other_modality_id', 'preparation', 'university', 'university_type', 'cycle', 'inscription_type', 'file', 'studied_university', 'updated_photo', 'state', 
        'description', 'state_evaluation', 'withdrawal_reason', 'withdrawal_datetime', 'postulant_id', 'user_id', 'enrollment_id'//'percentage'
    ];

    protected $append = ['studied_university_value', 'state_evaluation_value'];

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

    public function getStateEvaluationValueAttribute()
    {
        if($this->state_evaluation == $this::ELIGIBLE) return 'APTO';
        if($this->state_evaluation == $this::WITHDRAWN) return 'RETIRADO DEL EXAMEN';
        if($this->state_evaluation == $this::NOELIGIBLE) return 'NO APTO';
    }

    public function getStudiedUniversityValueAttribute()
    {
        switch ($this->studied_university) {
            case 1:
                return 'PRIMERA CARRERA UNIVERSITARIA';
            case 2:
                return 'SEGUNDA CARRERA UNIVERSITARIA';
            case 3:
                return 'TERCERA CARRERA UNIVERSITARIA';
            case 4:
                return 'CUARTA CARRERA UNIVERSITARIA';
            case 5:
                return 'QUINTA CARRERA UNIVERSITARIA';
            default:
                return 'Valor Desconocido';
        }
    }

    public function desks() {
        return $this->hasMany(Desk::class);
    }

    public function postulant(){
        return $this->belongsTo(Postulant::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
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
        return $this->hasMany(Score::class, 'enrollment_id');
    }

    public function final_score(){
        return $this->hasOne(FinalScore::class);
    }

    public function enrollment(){
        return $this->belongsTo(Enrollment::class);
    }
}
