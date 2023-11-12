<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WrongQuestion extends Model
{
    use HasFactory;

    protected $fillable = ['question_number', 'question_score', 'reason', 'area_id', 'exam_id'];

    public function area(){
        return $this->belongsTo(Area::class);
    }
}
