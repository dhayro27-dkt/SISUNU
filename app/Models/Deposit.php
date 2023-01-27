<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deposit extends Model
{
    use HasFactory;

    protected $fillable = ['document_type_id', 'document_number', 'movement_number', 'payment_date', 'amount_deposited',
                           'state', 'observation', 'payment_concept_id', 'account_id', 'collection_detail_id'];


    // public static function create(array $attributes = []){
    //     $concept = PaymentConcept::find($attributes['payment_concept_id']);

    //     if($concept->type) $attributes['state'] = 1;
    //     else $attributes['state'] = 0;

    //     $deposit = static::query()->create($attributes);
    //     return $deposit;
    // }

    protected function amountDeposited(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => number_format($value, 2)
        );
    }

    public function account(){
        return $this->belongsTo(Account::class);
    }

    public function payment_concept(){
        return $this->belongsTo(PaymentConcept::class);
    }
}
