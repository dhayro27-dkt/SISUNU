<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinalScore extends Model
{
    use HasFactory;

    const INGRESO = 1;
    const NOINGRESO = 2;
    const RENUNCIO = 3;
    const ABANDONO = 4;
    const NOMATRICULADO = 5;

    protected $fillable = ['final_score_value', 'order_merit_general', 'order_merit_career', 'order_merit_area', 
                            'state_evaluation', 'state_regulation', 'convocatory_modality_id', 'enrollment_id', 'cepreunu_enrollment_id'];

    protected $appends = ['state_evaluation_value', 'state_regulation_value'];

    protected function finalScoreValue(): Attribute
    {
        return Attribute::make(get: fn ($value) => decrypt($value));
    }

    public function getStateEvaluationValueAttribute(){
        if($this->attributes['state_evaluation'] === 1) return "INGRESÓ";
        else if($this->attributes['state_evaluation'] === 2) return "NO INGRESÓ";
        else if($this->attributes['state_evaluation'] === 3) return "NSP";
        return "Error...";
    }

    public function getStateRegulationValueAttribute(){
        if($this->attributes['state_regulation'] === 1) return "INGRESÓ";
        else if($this->attributes['state_regulation'] === 2) return "NO INGRESÓ";
        else if($this->attributes['state_regulation'] === 3) return "RENUNCIÓ";
        else if($this->attributes['state_regulation'] === 4) return "ABANDONÓ";
        else if($this->attributes['state_regulation'] === 5) return "NO SE MATRICULÓ";
        return "Error de datos...";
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

    public function cepreunu_enrollment()
    {
        return $this->belongsTo(CepreunuEnrollment::class);
    }
}
