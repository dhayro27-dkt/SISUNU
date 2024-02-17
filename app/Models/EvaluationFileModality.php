<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationFileModality extends Model
{
    use HasFactory;

    protected $fillable = ['convocatory_modality_id', 'evaluation_file_id'];

    public function convocatory_modality(){
        return $this->belongsTo(ConvocatoryModality::class);
    }

    public function evaluation_file(){
        return $this->belongsTo(EvaluationFile::class);
    }
}
