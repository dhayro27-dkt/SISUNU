<?php

namespace App\Models;

use App\Casts\CheckState;
use App\Casts\CheckCepreunuState;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Convocatory extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = ['name', 'factor_item', 'automatic_item', 'start_date', 'end_date', 'cepreunu_start_date', 'cepreunu_end_date', 'name_resolution_vacants', 'path_resolution_vacants',
    'name_resolution_cronogram', 'path_resolution_cronogram', 'name_resolution_prospect', 'path_resolution_prospect',
    'process_id', 'convocatory_id'];

    protected $appends = ['url_resolution_vacants', 'url_resolution_cronogram', 'url_resolution_prospect', 'state', 'cepreunu_state'];

    public function getUrlResolutionVacantsAttribute(){
        if(isset($this->attributes['path_resolution_vacants'])) {
            $path = route('convocatory.pdf', [$this->attributes['id'], 'vacants']);
            return $path;
        }
        return '';
    }

    public function getUrlResolutionCronogramAttribute(){
        if(isset($this->attributes['path_resolution_cronogram'])) {
            $path = route('convocatory.pdf', [$this->attributes['id'], 'cronogram']);
            return $path;
        }
        return '';
    }

    public function getUrlResolutionProspectAttribute(){
        if(isset($this->attributes['path_resolution_prospect'])) {
            $path = route('convocatory.pdf', [$this->attributes['id'], 'prospect']);
            return $path;
        }
        return '';
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value),
        );
    }

    protected function nameResolutionVacants(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value),
        );
    }

    protected function nameResolutionCronogram(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value),
        );
    }

    public function process(){
        return $this->belongsTo(Process::class);
    }

    public function convocatory(){
        return $this->belongsTo(Convocatory::class, 'convocatory_id', 'id');
    }

    public function convocatory_modalities(){
        return $this->hasMany(ConvocatoryModality::class);
    }

    public function simulacrums(){
        return $this->hasMany(Simulacrum::class);
    }

    protected $casts = [
        'state' => CheckState::class,
        'cepreunu_state' => CheckCepreunuState::class
    ];
}
