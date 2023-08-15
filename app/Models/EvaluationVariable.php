<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationVariable extends Model
{
    use HasFactory;

    protected $fillable = ['variable', 'description', 'date', 'examen', 'convocatory_modality_id', 'simulacrum_id'];
}
