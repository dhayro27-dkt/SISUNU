<?php

namespace App\Models;

use DateTime;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;

class Deposit extends Model implements Auditable
{
    use SoftDeletes;

    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    const STATELESS = 2; //sin estado
    const AVAILABLE = 1; //available
    const NOT_AVAILABLE = 0; //no available

    const CHANGE_CAREER = 12;

    protected $fillable = ['document_type_id', 'document_number', 'movement_number', 'payment_date', 'amount_deposited', 'state',
                           'observation', 'payment_concept_id', 'account_id', 'collection_detail_id', 'user_id', 'deposit_id'];

    protected $appends = ['payment_date_format', 'amount_deposited_format', 'show_details'];

    public function getPaymentDateFormatAttribute()
    {
        $date = new DateTime($this->payment_date);
        return $date->format('d-m-Y');
    }

    protected function amountDepositedFormat(): Attribute
    {
        return new Attribute(
            get: fn ($value, $attributes) => number_format($attributes['amount_deposited'], 2),
        );
    }

    protected function getShowDetailsAttribute()
    {
        return false;
    }

    public function scopeNotValidated($query)
    {
        return $query->whereNull('payment_concept_id')->whereNull('collection_detail_id');
    }

    public function document_type(){
        return $this->belongsTo(DocumentType::class);
    }

    public function account(){
        return $this->belongsTo(Account::class);
    }

    public function payment_concept(){
        return $this->belongsTo(PaymentConcept::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function deposit_details(){
        return $this->hasMany(Deposit::class, 'deposit_id', 'id');
    }

    public function deposit_father(){
        return $this->belongsTo(Deposit::class, 'deposit_id', 'id');
    }

    public function enrollments()
    {
        return $this->belongsToMany(Deposit::class, 'deposit_enrollment')
                    ->whereNull('deposit_enrollment.deleted_at');
    }
}
