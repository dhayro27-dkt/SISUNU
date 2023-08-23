<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    use HasFactory;

    protected $fillable = ['number', 'file_path', 'floor_id', 'worker_id'];

    public function desks() {
        return $this->hasMany(Desk::class);
    }

    public function floor()
    {
        return $this->belongsTo(Floor::class);
    }

    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }
}
