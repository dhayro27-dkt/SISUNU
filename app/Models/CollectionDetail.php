<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class CollectionDetail extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'customer_name', 'references', 'source_amount', 'amount_deposited', 'delinquent_amount', 'payment_office', 'movement_number', 'payment_date',
        'value_type', 'input_channel', 'data_details', 'observation', 'office_id', 'state', 'account_id', 'collection_id'
    ];

    protected $appends = ['amount_deposited_format'];

    protected function amountDepositedFormat(): Attribute
    {
        return new Attribute(
            get: fn ($value, $attributes) => number_format($attributes['amount_deposited'], 2),
        );
    }

    public function scopeAvailable($query) //disponibles
    {
        return $query->where('office_id', Collection::OFFICE_DA)->where('state', 1);
    }

    public function account(){
        return $this->belongsTo(Account::class);
    }

    public function collection(){
        return $this->belongsTo(Collection::class);
    }
}
