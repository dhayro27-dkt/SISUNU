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

        $sanctioned = SanctionedPerson::where('person_id', $attributes['id'])->orderBy('id', 'desc')->first();
        $state = true;

        if($sanctioned){
            $start_date = $sanctioned->start_date;
            $end_date = $sanctioned->end_date;
            $startDate = Carbon::createFromFormat('Y-m-d H:i:s', $start_date);
            $endDate = Carbon::createFromFormat('Y-m-d H:i:s', $end_date);
            $checkDate = Carbon::now()->between($startDate, $endDate);

            if($checkDate) $state = false;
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
