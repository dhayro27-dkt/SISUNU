<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModalityPaymentType extends Model
{
    use HasFactory;

    protected $table = 'modality_payment_type';

    protected $fillable = ['modality_id', 'payment_type_id', 'order', 'amount', 'exist_amount_by_registered', 'check_out', 'state'];

    public function modality(){
        return $this->belongsTo(Modality::class);
    }
}
