<?php

namespace App\Casts;

use App\Models\ConvocatoryModality;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class CheckStateExtemporaneousInscription implements CastsAttributes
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
        $state = false;
        if($attributes['exists_extemporaneous']){
            $start_date = $attributes['start_date_extemporaneous'];
            $end_date = $attributes['end_date_extemporaneous'];
            $start_time = $attributes['start_time'];
            $end_time = $attributes['end_time'];
            // dd($startDate);
            // dd($start_date);
            $startDate = Carbon::createFromFormat('Y-m-d H:i:s', $start_date.' '.$start_time);
            $endDate = Carbon::createFromFormat('Y-m-d H:i:s', $end_date.' '.$end_time);
            $checkDate = Carbon::now()->between($startDate, $endDate);
            if($checkDate) $state = true;
            else if($attributes['exists_extemporaneous']){
                $startDate = Carbon::createFromFormat('Y-m-d H:i:s', $attributes['start_date_extemporaneous'].' '.$start_time);
                $endDate = Carbon::createFromFormat('Y-m-d H:i:s', $attributes['end_date_extemporaneous'].' '.$end_time);
                if(Carbon::now()->between($startDate, $endDate)) $state = true;
            }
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
