<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Exam extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'name',
        'convocatory_id',
        'place_id', //lugar del examen
        'exact_location', //ubicación exacta del examen
        'exam_date',
        'entry_start_time',//hora de inicio de ingreso al examen
        'entry_end_time',//hora de finalizacion de ingreso al examen
        'correct_score',
        'incorrect_score',
        'blank_score',
        'exam_type', //tipo de examen (Admisión - Cepreunu - Simulacro)
        'support_file', //archivo de asistencia
    ];
}
