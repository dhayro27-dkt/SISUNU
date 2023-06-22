<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlternativePerson extends Model
{
    use HasFactory;

    protected $table = 'alternative_person';

    protected $fillable = ['answer_description', 'answer_type', 'question_id', 'alternative_id', 'person_id'];
}
