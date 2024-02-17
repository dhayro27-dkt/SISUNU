<?php

namespace App\Casts;

use App\Models\SanctionedPerson;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class CheckStateEvaluationFile implements CastsAttributes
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

        $start_date = Carbon::parse($start_date . ' 00:00:01');
        $end_date = Carbon::parse($end_date . ' 23:59:59');

        $checkDate = Carbon::now()->between($start_date, $end_date);

        $state = 2;
        if($checkDate) $state = 1;
        else if($start_date->isPast()) $state = 0;
        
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
