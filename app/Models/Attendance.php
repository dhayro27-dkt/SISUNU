<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = ['entry_datetime', 'exam_id', 'desk_id'];

    public function desk(){
        return $this->belongsTo(Desk::class);
    }
}
