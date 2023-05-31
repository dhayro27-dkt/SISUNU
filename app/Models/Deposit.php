<?php

namespace App\Models;

use DateTime;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deposit extends Model
{
    use HasFactory;

    protected $fillable = ['document_type_id', 'document_number', 'movement_number', 'payment_date', 'amount_deposited',
                           'state', 'observation', 'payment_concept_id', 'account_id', 'collection_detail_id', 'user_id'];

    protected $appends = ['payment_date_format'];

    public function getPaymentDateFormatAttribute()
    {
        $date = new DateTime($this->payment_date);
        return $date->format('d-m-Y');
    }

    protected function amountDeposited(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => number_format($value, 2)
        );
    }

    public function scopeNotValidated($query)
    {
        return $query->whereNull('collection_detail_id');
    }

    public function account(){
        return $this->belongsTo(Account::class);
    }

    public function payment_concept(){
        return $this->belongsTo(PaymentConcept::class);
    }
}
