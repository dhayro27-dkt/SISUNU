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
        'simulacrum_place_id',
        'evaluation_variable_id',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function convocatory_modality_place()
    {
        return $this->belongsTo(ConvocatoryModalityPlace::class);
    }

    public function simulacrum_place()
    {
        return $this->belongsTo(SimulacrumPlace::class);
    }

    public function evaluation_variable()
    {
        return $this->belongsTo(EvaluationVariable::class);
    }
}
