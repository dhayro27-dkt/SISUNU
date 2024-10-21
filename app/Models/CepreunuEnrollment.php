<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;

class CepreunuEnrollment extends Model implements Auditable
{
    use SoftDeletes;
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    const ELIGIBLE = 1; // APTO
    const WITHDRAWN = 2; // RETIRADO
    const NOELIGIBLE = 3; // NO-APTO

    const ABANDONO = 0;
    const INSCRITO = 1;

    protected $fillable = ['exam_code', 'convocatory_modality_place_id', 'convocatory_modality_vacancy_id', 'state', 
        'description', 'state_evaluation', 'withdrawal_reason', 'withdrawal_datetime', 'student_id',
        // 'user_id', 'percentage'
    ];

    public function student(){
        return $this->belongsTo(Student::class);
    }

    public function convocatory_modality_place(){
        return $this->belongsTo(ConvocatoryModalityPlace::class);
    }

    public function convocatory_modality_vacancy(){
        return $this->belongsTo(ConvocatoryModalityVacancy::class);
    }

    public function scores(){
        return $this->hasMany(Score::class, 'cepreunu_enrollment_id');
    }

    public function final_score(){
        return $this->hasOne(FinalScore::class);
    }
}
