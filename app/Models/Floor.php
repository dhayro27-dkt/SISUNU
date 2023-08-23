<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Floor extends Model
{
    use HasFactory;

    protected $fillable = ['number', 'file_path', 'pavilion_id', 'worker_id'];

    public function classrooms() {
        return $this->hasMany(Classroom::class);
    }

    public function pavilion()
    {
        return $this->belongsTo(Pavilion::class);
    }

    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }
}
