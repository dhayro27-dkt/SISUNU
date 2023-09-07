<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Factor extends Model
{
    use HasFactory;

    protected $fillable = ['vacancy_total', 'vacancy_available', 'vacancy_cover', 'vacancy_tie', 
                        'apply_factor', 'max_score', 'factor_value', 'convocatory_modality_vacancy_id'];

    protected $appends = ['vacancy_available_percentage', 'vacancy_cover_percentage'];

    protected function maxScore(): Attribute
    {
        return Attribute::make(get: fn ($value) => decrypt($value));
    }

    protected function factorValue(): Attribute
    {
        return Attribute::make(get: fn ($value) => decrypt($value));
    }

    public function getVacancyAvailablePercentageAttribute(){
        $available = $this->attributes['vacancy_available'];
        $total = $this->attributes['vacancy_total'];
        
        $percentageAvailable = ($available / $total) * 100;

        return number_format($percentageAvailable, 2);
    }

    public function getVacancyCoverPercentageAttribute(){
        $cover = $this->attributes['vacancy_cover'];
        $total = $this->attributes['vacancy_total'];

        $percentageCover = ($cover / $total) * 100;
        
        return number_format($percentageCover, 2);
    }

    public function convocatory_modality_vacancy()
    {
        return $this->belongsTo(ConvocatoryModalityVacancy::class);
    }
}
