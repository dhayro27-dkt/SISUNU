<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Account extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'value', 'order', 'type_file', 'state', 'payment_entity_id'
    ];

    public static function create(array $attributes = []){
        $payment_entity_id = $attributes['payment_entity_id'];
    	$order = static::query()->where('payment_entity_id', $payment_entity_id)->count() + 1;
        $paymentEntity = static::query()->create([
        	'value' => $attributes['value'],
            'type_file' => $attributes['type_file'],
    		'order' => $order,
    		'state' => $attributes['state'],
    		'payment_entity_id' => $payment_entity_id,
        ]);
        return $paymentEntity;
    }

    public function paymentEntity(){
        return $this->belongsTo(PaymentEntity::class);
    }
}
