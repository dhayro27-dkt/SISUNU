<?php

namespace App\Casts;

use App\Models\ConvocatoryModality;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class CheckStateModalityPlaceInscription implements CastsAttributes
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
        $start_date = $attributes['start_date'];
        $end_date = $attributes['end_date'];
        $start_time = $attributes['start_time'];
        $end_time = $attributes['end_time'];
        // dd($startDate);
        // dd($start_date);
        $startDate = Carbon::createFromFormat('Y-m-d H:i:s', $start_date.' '.$start_time);
        $endDate = Carbon::createFromFormat('Y-m-d H:i:s', $end_date.' '.$end_time);
        $state = 2;

        if(Carbon::now()->between($startDate, $endDate)) {
            $state = 1;
        }else if($attributes['exists_extemporaneous']){
            $startDateExt = Carbon::createFromFormat('Y-m-d H:i:s', $attributes['start_date_extemporaneous'].' '.$start_time);
            $endDateExt = Carbon::createFromFormat('Y-m-d H:i:s', $attributes['end_date_extemporaneous'].' '.$end_time);
            if(Carbon::now()->between($startDateExt, $endDateExt)){
                $state = 1;
            }else if($startDateExt->isPast()){
                $state = 0;
            }
        }else if($startDate->isPast()){
            $state = 0;
        }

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
