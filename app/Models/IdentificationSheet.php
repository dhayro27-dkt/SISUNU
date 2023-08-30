<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IdentificationSheet extends Model
{
    use HasFactory;

    protected $fillable = ['data', 'identification', 'exam_code', 'exam_id', 'user_id', 'optic_sheet_id'];

    public function optic_sheet()
    {
        return $this->belongsTo(OpticSheet::class);
    }

    public function answer_sheets()
    {
        return $this->hasMany(AnswerSheet::class, 'identification', 'identification');
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function exam(){
        return $this->belongsTo(Exam::class);
    }
}
