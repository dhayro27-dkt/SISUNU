<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class FinalScore extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;

    use HasFactory;

    const POSIBLEABANDONO = 0;
    const INGRESO = 1;
    const NOINGRESO = 2;
    const RENUNCIO = 3;
    const ABANDONO = 4;
    const NOMATRICULADO = 5;
    const ANULADO = 6;
    
    const NSP = 3;
    
    protected $fillable = ['number_constancy', 'final_score_value', 'order_merit_general', 'order_merit_career', 'order_merit_area', 'academic_semester',
                            'state_evaluation', 'state_regulation', 'file', 'reason', 'not_enrollment_id', 'convocatory_modality_id', 'enrollment_id',
                            'cepreunu_enrollment_id'];

    protected $appends = ['state_evaluation_value', 'state_regulation_value'];

    protected function finalScoreValue(): Attribute
    {
        return Attribute::make(get: fn ($value) => decrypt($value));
    }

    public function getStateEvaluationValueAttribute(){
        $data = ['INGRESÓ', 'NO INGRESO', 'NSP'];
        return $data[$this->state_evaluation - 1];
    }

    public function getStateRegulationValueAttribute(){
        $data = ['POSIBLE ABANDONO', 'INGRESÓ', 'NO INGRESO', 'RENUNCIÓ', 'ABANDONÓ', 'NO SE MATRICULÓ', 'ANULADO'];
        return $data[$this->attributes['state_regulation']];
    }

    protected function correctScoreTotal(): Attribute
    {
        return Attribute::make(get: fn ($value) => decrypt($value));
    }

    public function convocatory_modality()
    {
        return $this->belongsTo(ConvocatoryModality::class);
    }

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function inmediately_bellows(){
        return $this->hasMany(FinalScore::class, 'not_enrollment_id', 'id');
    }

    public function cepreunu_enrollment()
    {
        return $this->belongsTo(CepreunuEnrollment::class);
    }
}
