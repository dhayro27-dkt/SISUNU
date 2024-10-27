<?php

namespace App\Casts;

use App\Models\ConvocatoryModalityPlace;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class CheckStateConvocatoryModality implements CastsAttributes
{
    /**
     * Transform the attribute from the underlying model values.
     *
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @param  string  $key
     * @param  mixed  $value
     * @param  array  $attributes
     * @return mixed
     */
    public function get($model, string $key, $value, array $attributes){

        $state = array(); /* VALORES [ 
                                {codigo => description}
                                0 => finished
                                1 => inscription
                                2 => evaluation
                                3 => entrega de documentos
                                4 => entrega de constancias
                                5 => esperando fechas
                            ]
                            */
        
        // =============================== STATE INSCRIPCIÓN ==================================

        $places = ConvocatoryModalityPlace::where('convocatory_modality_id', $attributes['id'])->get();
        $inscription = false;
        $culminated = false;

        foreach($places as $place){
            if($place->state_inscription == 1) {
                $inscription = true;
                break;
            }
            if(!$place->state_inscription) $culminated = true;
        }

        if($inscription) $state[] = [ 'code' => 1, 'culminated' => false, 'description' => 'inscription', 'value' => $inscription];
        else $state[] = [ 'code' => 1, 'culminated' => $culminated, 'description' => 'inscription', 'value' => $inscription];

        // =============================== STATE EVALUATION ==================================
        
        $maxEndDate = $places->flatMap(function($place) {
                        try {
                            $endDateTime = Carbon::parse("{$place->end_date} {$place->end_time}");
                            if($place->end_date_extemporaneous){
                                $endDateExtemporaneous = Carbon::parse("{$place->end_date_extemporaneous} {$place->end_time}");
                                return [$endDateTime, $endDateExtemporaneous];
                            }
                            return [$endDateTime];
                        } catch (\Exception $e) {
                            return [];
                        }
                    })
                    ->filter()
                    ->sortByDesc(fn($date) => $date->getTimestamp())
                    ->first();
        
        $date_exam = $attributes['exam_date'];
        $date_exam = Carbon::parse($date_exam . " 23:59:59");
        $date_max_inscription = Carbon::parse($maxEndDate);

        if($inscription){
            $state[] = ['code' => 2, 'culminated' => false, 'description' => 'evaluation', 'value' => false ];
        }else if($culminated){
            if($date_exam->greaterThan($date_max_inscription)){
                if(Carbon::now()->between($date_max_inscription, $date_exam)){
                    $state[] = [ 'code' => 2, 'culminated' => false, 'description' => 'evaluation', 'value' => true ];
                }else{
                    $state[] = ['code' => 2, 'culminated' => true, 'description' => 'evaluation', 'value' => false ];
                }
            }else{
                $state[] = ['code' => 2, 'culminated' => true, 'description' => 'evaluation', 'value' => false ];
            }
        }else{
            if($date_exam->greaterThan($date_max_inscription)){
                $state[] = [ 'code' => 2, 'culminated' => false, 'description' => 'evaluation', 'value' => false ]; 
            }else{
                $state[] = ['code' => 2, 'culminated' => false, 'description' => 'evaluation', 'value' => true ];
            }
        }

        // =============================== STATE DELIVERY OF DOCUMENTS ===============================

        $start_date = $attributes['start_date_documents'];
        $end_date = $attributes['end_date_documents'];

        $startDate = Carbon::createFromFormat('Y-m-d H:i:s', $start_date);
        $endDate = Carbon::createFromFormat('Y-m-d H:i:s', $end_date);
        $checkDate = Carbon::now()->between($startDate, $endDate);

        if($checkDate) $state[] = [ 'code' => 3, 'culminated' => false, 'description' => 'document', 'value' => true];
        else if($startDate->isPast()) $state[] = [ 'code' => 3, 'culminated' => true, 'description' => 'document', 'value' => false];
        else $state[] = [ 'code' => 3, 'culminated' => false, 'description' => 'document', 'value' => false];

        // =============================== STATE DELIVERY OF CONSTANCIES ==================================

        $start_date = $attributes['start_date_constancies'];
        $end_date = $attributes['end_date_constancies'];

        $startDate = Carbon::createFromFormat('Y-m-d H:i:s', $start_date);
        $endDate = Carbon::createFromFormat('Y-m-d H:i:s', $end_date);
        $checkDate = Carbon::now()->between($startDate, $endDate);

        if($checkDate) $state[] = [ 'code' => 4, 'culminated' => false, 'description' => 'constancy', 'value' => true ];
        else if($startDate->isPast()) $state[] = [ 'code' => 4, 'culminated' => true, 'description' => 'constancy', 'value' => false];
        else $state[] = [ 'code' => 4, 'culminated' => false, 'description' => 'constancy', 'value' => false ];
        
        // ===================================== STATE DUE DATE ======================================

        $culminated = true;
        $code = 0;
        $description = 'finished';
        foreach($state as $s){
            if($s['value'] || !$s['culminated']){ //si los cronogramas aún están activos
                $culminated = false;
                $code = 5;
                $description = 'waiting_dates';
                break;
            }
        }

        $state[] = [ 'code' => $code, 'culminated' => $culminated, 'description' => $description, 'value' => true ];
            
        // =============================== END DUE DATE ==================================

        return $state;
        
    }

    /**
     * Transform the attribute to its underlying model values.
     *
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @param  string  $key
     * @param  mixed  $value
     * @param  array  $attributes
     * @return mixed
     */
    public function set($model, string $key, $value, array $attributes){

    }

}
