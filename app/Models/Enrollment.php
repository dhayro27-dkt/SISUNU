<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = ['convocatory_modality_place_id', 'convocatory_modality_vacancy_id', 'payment_type_id',
        'other_modality_id', 'preparation', 'university', 'university_type', 'cycle', 'type', 'state', 'description', 'person_id'
    ];
}
