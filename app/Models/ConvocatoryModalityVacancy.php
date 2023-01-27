<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConvocatoryModalityVacancy extends Model
{
    use HasFactory;

    protected $fillable = ['total', 'available', 'cover', 'tie', 'convocatory_modality_id', 'headquarter_id', 'career_id'];
}
