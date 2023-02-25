<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CepreunuEnrollment extends Model
{
    use HasFactory;

    public function person(){
        return $this->belongsTo(Person::class);
    }

    public function convocatory_modality_place(){
        return $this->belongsTo(ConvocatoryModalityPlace::class);
    }

    public function convocatory_modality_vacancy(){
        return $this->belongsTo(ConvocatoryModalityVacancy::class);
    }
}
