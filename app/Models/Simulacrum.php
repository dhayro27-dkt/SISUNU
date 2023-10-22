<?php

namespace App\Models;

use App\Casts\CheckStateSimulacrum;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Simulacrum extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = ['description', 'exam_date', 'beneficiaries', 'amount', 'evaluation_formula_id', 'convocatory_id'];

    protected $appends = ['state', 'amount_format'];

    protected function amountFormat(): Attribute
    {
        return new Attribute(
            get: fn ($value, $attributes) => number_format($attributes['amount'], 2),
        );
    }

    public function evaluation_variables(){
        return $this->hasMany(EvaluationVariable::class);
    }

    public function evaluation_formula()
    {
        return $this->belongsTo(EvaluationFormula::class);
    }

    public function convocatory()
    {
        return $this->belongsTo(Convocatory::class);
    }

    public function places()
    {
        return $this->belongsToMany(Place::class, 'simulacrum_places', 'simulacrum_id', 'exam_place_id');
    }

    public function requirements()
    {
        return $this->belongsToMany(Requirement::class, 'simulacrum_requirements')->withPivot('mandatory', 'required_registration');
    }

    public function simulacrum_places()
    {
        return $this->hasMany(SimulacrumPlace::class);
    }

    public function simulacrum_final_scores()
    {
        return $this->hasMany(SimulacrumFinalScore::class);
    }

    protected $casts = [
        'state' => CheckStateSimulacrum::class,
    ];
}
