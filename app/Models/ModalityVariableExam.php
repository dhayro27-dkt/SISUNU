<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModalityVariableExam extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id',
        'convocatory_modality_place_id',
        'evaluation_variable_id',
    ];

    public function convocatory_modality_place()
    {
        return $this->belongsTo(ConvocatoryModalityPlace::class);
    }

    public function evaluation_variable()
    {
        return $this->belongsTo(EvaluationVariable::class);
    }
}
