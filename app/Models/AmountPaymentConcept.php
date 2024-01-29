<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AmountPaymentConcept extends Model
{
    use HasFactory;

    protected $fillable = [
        'order', 'description', 'amount', 'payment_concept_id'
    ];

    public static function create(array $attributes = []){
        $payment_concept_id = $attributes['payment_concept_id'];
    	$order = static::query()->where('payment_concept_id', $payment_concept_id)->count() + 1;
        $paymentEntity = static::query()->create([
        	'description' => $attributes['description'],
            'amount' => $attributes['amount'],
    		'order' => $order,
    		'payment_concept_id' => $payment_concept_id,
        ]);
        return $paymentEntity;
    }

    public function payment_concept()
    {
        return $this->belongsTo(PaymentConcept::class);
    }
}
