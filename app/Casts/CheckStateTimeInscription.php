<?php

namespace App\Casts;

use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class CheckStateTimeInscription implements CastsAttributes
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
        $start_time = $attributes['start_time'];
        $end_time = $attributes['end_time'];
        $now = Carbon::now();
        // dd($startTime);
        // dd($start_time);
        $startTime = Carbon::createFromFormat('Y-m-d H:i:s', $now->format('Y-m-d')." ".$start_time);
        $endTime = Carbon::createFromFormat('Y-m-d H:i:s', $now->format('Y-m-d')." ".$end_time);
        $checkTime = $now->between($startTime, $endTime);
        $state = false;
        if($checkTime) $state = true;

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
