<?php

namespace App\Models;

use App\Casts\CheckState;
use App\Casts\CheckStateTimeInscription;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class SimulacrumPlace extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = ['start_date', 'end_date', 'start_time', 'end_time', 'inscription_type', 'days', 'simulacrum_id', 'exam_place_id'];

    protected $appends = ['state_inscription', 'state_time_inscription'];

    public function simulacrum(){
        return $this->belongsTo(Simulacrum::class);
    }

    public function simulacrum_enrollments(){
        return $this->hasMany(SimulacrumEnrollment::class);
    }

    public function exam_place(){
        return $this->belongsTo(Place::class, 'exam_place_id', 'id')->select('id', 'name');
    }

    protected $casts = [
        'state_inscription' => CheckState::class,
        'state_time_inscription' => CheckStateTimeInscription::class,
    ];
}
