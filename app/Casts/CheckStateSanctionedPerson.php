<?php

namespace App\Casts;

use App\Models\SanctionedPerson;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class CheckStateSanctionedPerson implements CastsAttributes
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

        $end_date = $end_date ? Carbon::parse($end_date) : null;
        $start_date = Carbon::parse($start_date);

        if ($end_date === null) {
            return Carbon::now()->gte($start_date->startOfDay());
        }

        return Carbon::now()->between($start_date->startOfDay(), $end_date->endOfDay());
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
