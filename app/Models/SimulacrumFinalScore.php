<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SimulacrumFinalScore extends Model
{
    use HasFactory;

    protected $fillable = ['final_score_value', 'order_merit_general', 'state_evaluation', 'simulacrum_id', 'simulacrum_enrollment_id'];

    protected $appends = ['state_evaluation_value'];

    protected function finalScoreValue(): Attribute
    {
        return Attribute::make(get: fn ($value) => decrypt($value));
    }

    public function getStateEvaluationValueAttribute(){
        if($this->attributes['state_evaluation'] === 1) return "(*)"; //BENEFICIADO
        else if($this->attributes['state_evaluation'] === 2) return ""; //NO BENEFICIADO
        else if($this->attributes['state_evaluation'] === 3) return ""; //(**) NSP
        return "Error...";
    }

    public function simulacrum()
    {
        return $this->belongsTo(Simulacrum::class);
    }

    public function simulacrum_enrollment()
    {
        return $this->belongsTo(SimulacrumEnrollment::class);
    }
}
