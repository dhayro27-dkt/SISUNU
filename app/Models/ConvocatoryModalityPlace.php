<?php

namespace App\Models;

use App\Casts\CheckStateExtemporaneousInscription;
use App\Casts\CheckStateModalityPlaceInscription;
use App\Casts\CheckStateTimeInscription;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class ConvocatoryModalityPlace extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = ['convocatory_modality_id', 'place_id', 'exam_place_id', 'start_date', 'end_date', 'start_time', 'end_time', 'exists_extemporaneous',
    'start_date_extemporaneous', 'end_date_extemporaneous', 'amount_extemporaneous', 'inscription_type', 'access_type', 'inscription_url', 'days'];

    protected $appends = ['state_inscription', 'state_time_inscription', 'state_extemporaneous'];

    public function place(){
        return $this->belongsTo(Place::class)->select('id', 'name');
    }

    public function convocatory_modality(){
        return $this->belongsTo(ConvocatoryModality::class);
    }

    public function exam_place(){
        return $this->belongsTo(Place::class, 'exam_place_id')->select('id', 'name');
    }

    public function enrollments(){
        return $this->hasMany(Enrollment::class);
    }

    protected $casts = [
        'state_inscription' => CheckStateModalityPlaceInscription::class,
        'state_time_inscription' => CheckStateTimeInscription::class,
        'state_extemporaneous' => CheckStateExtemporaneousInscription::class,
    ];
}
