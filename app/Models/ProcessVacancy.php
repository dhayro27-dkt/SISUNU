<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class ProcessVacancy extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = ['total', 'available', 'cover', 'tie', 'process_id', 'headquarter_id', 'career_id', 'modality_id'];

    public function headquarter(){
        return $this->belongsTo(Headquarter::class);
    }

    public function career(){
        return $this->belongsTo(Career::class);
    }
}
