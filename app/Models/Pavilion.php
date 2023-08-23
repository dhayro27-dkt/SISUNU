<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pavilion extends Model
{
    use HasFactory;

    protected $fillable = ['number', 'file_path', 'exam_id', 'worker_id'];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function floors()
    {
        return $this->hasMany(Floor::class);
    }

    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }
}
