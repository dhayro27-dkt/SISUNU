<?php

namespace App\Models;

use App\Casts\CheckStateModalityConstancy;
use App\Casts\CheckStateModalityDocument;
use App\Casts\CheckStateModalityInscription;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConvocatoryModality extends Model
{
    use HasFactory;

    protected $fillable = ['min_year_graduation', 'max_year_graduation', 'exam_date', 'start_date_documents', 'end_date_documents',
    'start_date_constancies', 'end_date_constancies', 'order', 'convocatory_id', 'modality_id', 'state'];

    protected $appends = ['state_date_document', 'state_date_constancy'];

    public static function create(array $attributes = []){
        $convocatory_id = $attributes['convocatory_id'];
        $modality_id = $attributes['modality_id'];
    	$order = static::query()->where('convocatory_id', $convocatory_id)->where('modality_id', $modality_id)->count() + 1;
        $paymentEntity = static::query()->create([
        	'exam_date' => $attributes['exam_date'],
        	'start_date_documents' => $attributes['start_date_documents'],
        	'end_date_documents' => $attributes['end_date_documents'],
        	'start_date_constancies' => $attributes['start_date_constancies'],
        	'end_date_constancies' => $attributes['end_date_constancies'],
            'min_year_graduation' => $attributes['min_year_graduation'],
            'max_year_graduation' => $attributes['max_year_graduation'],
    		'order' => $order,
    		'convocatory_id' => $convocatory_id,
    		'modality_id' => $modality_id,
            'state' => 1
        ]);
        return $paymentEntity;
    }

    public function modality(){
        return $this->belongsTo(Modality::class);
    }

    public function convocatory(){
        return $this->belongsTo(Convocatory::class);
    }

    public function places(){
        return $this->belongsToMany(Place::class, 'convocatory_modality_places');
    }

    public function convocatory_modality_places(){
        return $this->hasMany(ConvocatoryModalityPlace::class);
    }

    public function vacancies(){
        return $this->hasMany(ConvocatoryModalityVacancy::class);
    }

    protected $casts = [
        'state_date_document' => CheckStateModalityDocument::class,
        'state_date_constancy' => CheckStateModalityConstancy::class,
    ];
}
