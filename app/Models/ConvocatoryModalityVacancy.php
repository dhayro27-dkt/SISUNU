<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class ConvocatoryModalityVacancy extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = ['total', 'available', 'cover', 'tie', 'convocatory_modality_id', 'headquarter_id', 'career_id'];

    protected $appends = ['available_percentage', 'cover_percentage'];

    public function getAvailablePercentageAttribute(){
        $available = $this->attributes['available'];
        $total = $this->attributes['total'];
        
        $percentageAvailable = ($available / $total) * 100;

        return number_format($percentageAvailable, 2);
    }

    public function getCoverPercentageAttribute(){
        $cover = $this->attributes['cover'];
        $total = $this->attributes['total'];

        $percentageCover = ($cover / $total) * 100;
        
        return number_format($percentageCover, 2);
    }

    public function headquarter(){
        return $this->belongsTo(Headquarter::class);
    }

    public function career(){
        return $this->belongsTo(Career::class);
    }

    public function convocatory_modality(){
        return $this->belongsTo(ConvocatoryModality::class);
    }
}
