<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentConcept extends Model
{
    use HasFactory;

    protected $fillable = ['order', 'description', 'type', 'state'];

    public static function create(array $attributes = []){
    	$order = static::query()->count() + 1;
        $question = static::query()->create([
    		'order' => $order,
        	'description' => $attributes['description'],
    		'type' => $attributes['type'],
    		'state' => 1,
        ]);
        return $question;
    }

    /**
     * Interact with the .
     *
     * @param  string  $value
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function description(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value),
        );
    }
}
