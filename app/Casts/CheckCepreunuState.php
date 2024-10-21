<?php

namespace App\Casts;

use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class CheckCepreunuState implements CastsAttributes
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

        if(isset($attributes['cepreunu_start_date']) && isset($attributes['cepreunu_end_date'])){

            $cepreunu_start_date = $attributes['cepreunu_start_date'];
            $cepreunu_end_date = $attributes['cepreunu_end_date'];

            if(isset($attributes['start_time'])) $cepreunu_start_date .= " " . $attributes['start_time'];
            if(isset($attributes['end_time'])) $cepreunu_end_date .= " " . $attributes['end_time'];
            
            $startDate = Carbon::createFromFormat('Y-m-d H:i:s', $cepreunu_start_date);
            $endDate = Carbon::createFromFormat('Y-m-d H:i:s', $cepreunu_end_date);
            $checkDate = Carbon::now()->between($startDate, $endDate);

            $state = 2;
            if($checkDate) $state = 1;
            else if($startDate->isPast()) $state = 0;
            
            return $state;
        }

        return 0;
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
