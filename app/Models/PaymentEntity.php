<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentEntity extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'order', 'state'];

    public static function create(array $attributes = []){
    	$order = static::query()->count() + 1;
        $paymentEntity = static::query()->create([
        	'name' => $attributes['name'],
    		'order' => $order,
    		'state' => $attributes['state'],
        ]);
        return $paymentEntity;
    }

    /**
     * Interact with the user's first name.
     *
     * @param  string  $value
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function name(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value),
        );
    }

    public function accounts(){
        return $this->hasMany(Account::class);
    }
}
