<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationCompetence extends Model
{
    use HasFactory;

    protected $fillable = ['total', 'correct_question', 'incorrect_question', 'blank_question', 'performance_level', 'percentage', 'final_score_id'];

    public function final_score(){
        return $this->belongsTo(FinalScore::class);
    }

}
