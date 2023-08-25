<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeySheet extends Model
{
    use HasFactory;

    protected $fillable = ['data', 'identification', 'answer', 'area_id', 'exam_id', 'user_id', 'optic_sheet_id'];

    public function area(){
        return $this->belongsTo(Area::class);
    }

    public function optic_sheet()
    {
        return $this->belongsTo(OpticSheet::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function exam(){
        return $this->belongsTo(Exam::class);
    }
}
