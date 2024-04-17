<?php

namespace App\Models;

use App\Casts\CheckState;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use OwenIt\Auditing\Contracts\Auditable;

class Process extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = ['name', 'year_study', 'start_date', 'end_date', 'redistributed_vacants', 'name_resolution_vacants', 'path_resolution_vacants', 'competence_model_id'];

    protected $appends = ['url_resolution_vacants', 'state'];

    public function getUrlResolutionVacantsAttribute(){

        if(isset($this->attributes['path_resolution_vacants'])) {
            $path = route('process.pdf_vacants', $this->attributes['id']);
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

    public function competence_model(){
        return $this->belongsTo(CompetenceModel::class);
    }

    public function vacancies(){
        return $this->hasMany(ProcessVacancy::class);
    }

    protected $casts = [
        'state' => CheckState::class
    ];

}
