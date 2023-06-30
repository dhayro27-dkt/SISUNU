<?php

namespace App\Casts;

use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class CheckState implements CastsAttributes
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

        if(isset($attributes['start_date']) && isset($attributes['end_date'])){

            $start_date = $attributes['start_date'];
            $end_date = $attributes['end_date'];

            if(isset($attributes['start_time'])) $start_date .= " " . $attributes['start_time'];
            if(isset($attributes['end_time'])) $end_date .= " " . $attributes['end_time'];
            // dd($startDate);
            // dd($start_date);
            $startDate = Carbon::createFromFormat('Y-m-d H:i:s', $start_date);
            $endDate = Carbon::createFromFormat('Y-m-d H:i:s', $end_date);
            $checkDate = Carbon::now()->between($startDate, $endDate);
            $state = 2;
            if($checkDate) $state = 1;
            else if($startDate->isPast()){
                $state = 0;
            }
            
            return $state;
        }

        return null;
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
