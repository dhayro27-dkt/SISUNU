<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Ramsey\Uuid\Uuid;

class Exam extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'description',
        'convocatory_id',
        'exam_place_id', //lugar del examen
        'exact_location', //ubicación exacta del examen
        'exam_date',
        'exam_start_time',//hora de inicio del examen
        'exam_end_time',//hora de finalizacion del examen
        'entry_start_time',//hora de inicio de ingreso al examen
        'entry_end_time',//hora de finalizacion de ingreso al examen
        'correct_score',
        'incorrect_score',
        'blank_score',
        'total_questions',
        'academic_aptitude',
        'type',
        'state',
    ];

    protected $appends = ['exam_type', 'state_attendance'];

    public function getExamTypeAttribute(){

       if($this->attributes['type'] === 'admission') return 'ADMISIÓN';
       else if($this->attributes['type'] === 'cepreunu') return 'CEPREUNU';
       else if($this->attributes['type'] === 'simulacrum') return 'SIMULACRO';

       return 'Error, Not Found!';
    }

    public function getStateAttendanceAttribute(){
        $date = Carbon::parse($this->attributes['exam_date']);
        $now = Carbon::now();
        
        if ($date->isSameDay($now)) return 1;
        elseif ($date->isPast()) return 0;
        return 2;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($exam) {
            $exam->code = self::generateUniqueSecretCode();
        });
    }

    private static function generateUniqueSecretCode()
    {
        return Uuid::uuid4()->toString();
    }

    public function pavilions()
    {
        return $this->hasMany(Pavilion::class);
    }

    public function convocatory()
    {
        return $this->belongsTo(Convocatory::class);
    }

    public function exam_place()
    {
        return $this->belongsTo(Place::class, 'exam_place_id');
    }

    public function modality_variable_exams(){
        return $this->hasMany(ModalityVariableExam::class);
    }

    public function identification_sheets()
    {
        return $this->hasMany(IdentificationSheet::class);
    }

    public function answer_sheets()
    {
        return $this->hasMany(AnswerSheet::class);
    }

    public function key_sheets()
    {
        return $this->hasMany(KeySheet::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function difficulty_indices()
    {
        return $this->hasMany(DifficultyIndex::class);
    }
}