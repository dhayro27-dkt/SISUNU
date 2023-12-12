<?php

namespace App\Models;

use App\Casts\CheckStateConvocatoryModality;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class ConvocatoryModality extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = ['min_year_graduation', 'max_year_graduation', 'exam_date', 'goal', 'start_date_documents', 'end_date_documents',
    'start_date_constancies', 'end_date_constancies', 'evaluation_formula_id', 'admission_type', 'order', 'convocatory_id', 'modality_id'];

    protected $appends = ['state'];

    public static function create(array $attributes = []){
        $convocatory_id = $attributes['convocatory_id'];
        $modality_id = $attributes['modality_id'];

    	$order = static::query()->where('convocatory_id', $convocatory_id)->where('modality_id', $modality_id)->count() + 1;
        $paymentEntity = static::query()->create([
        	'exam_date' => $attributes['exam_date'],
        	'goal' => $attributes['goal'],
        	'start_date_documents' => $attributes['start_date_documents'],
        	'end_date_documents' => $attributes['end_date_documents'],
        	'start_date_constancies' => $attributes['start_date_constancies'],
        	'end_date_constancies' => $attributes['end_date_constancies'],
            'min_year_graduation' => $attributes['min_year_graduation'],
            'max_year_graduation' => $attributes['max_year_graduation'],
            'evaluation_formula_id' => $attributes['evaluation_formula_id'],
    		'order' => $order,
    		'convocatory_id' => $convocatory_id,
    		'modality_id' => $modality_id,
        ]);
        return $paymentEntity;
    }

    public function modality(){
        return $this->belongsTo(Modality::class);
    }

    public function convocatory(){
        return $this->belongsTo(Convocatory::class);
    }

    public function certificate_modality(){
        return $this->hasOne(CertificateModality::class);
    }

    public function evaluation_formula(){
        return $this->belongsTo(EvaluationFormula::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function final_scores()
    {
        return $this->hasMany(FinalScore::class);
    }

    public function places(){
        return $this->belongsToMany(Place::class, 'convocatory_modality_places');
    }

    public function exam_places(){
        return $this->belongsToMany(Place::class, 'convocatory_modality_places', 'convocatory_modality_id', 'exam_place_id');
    }

    public function convocatory_modality_places(){
        return $this->hasMany(ConvocatoryModalityPlace::class);
    }

    public function evaluation_variables(){
        return $this->hasMany(EvaluationVariable::class);
    }

    public function vacancies(){
        return $this->hasMany(ConvocatoryModalityVacancy::class);
    }

    protected $casts = [
        'state' => CheckStateConvocatoryModality::class,
    ];
}
