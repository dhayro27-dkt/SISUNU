<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = ['convocatory_modality_id', 'convocatory_modality_place_id', 'convocatory_modality_vacancy_id', 'payment_type_id',
        'other_modality_id', 'preparation', 'university', 'university_type', 'cycle', 'type', 'updated_photo', 'state', 'description', 'person_id'
    ];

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
        return $this->belongsToMany(Deposit::class);
    }

    public function requirements(){
        return $this->belongsToMany(Requirement::class, 'enrollment_requirements');
    }
}
