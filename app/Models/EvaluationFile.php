<?php

namespace App\Models;

use App\Casts\CheckStateEvaluationFile;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationFile extends Model
{
    use HasFactory;

    const EVALUATED = 1;

    protected $fillable = ['description', 'start_date', 'end_date', 'publication_results', 'evaluated', 'convocatory_id'];

    protected $appends = ['state'];

    public function convocatory(){
        return $this->belongsTo(Convocatory::class);
    }

    public function evaluation_file_modalities(){
        return $this->hasMany(EvaluationFileModality::class);
    }

    protected $casts = [
        'state' => CheckStateEvaluationFile::class
    ];
}
