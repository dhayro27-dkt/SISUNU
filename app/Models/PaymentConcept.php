<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class PaymentConcept extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = ['order', 'description', 'minimum_amount', 'change_status', 'type', 'state'];

    const INSCRIPTION = 1;
    const SIMULACRUM = 2;
    const OTROS = 0;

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

    public function amounts()
    {
        return $this->hasMany(AmountPaymentConcept::class);
    }
}
