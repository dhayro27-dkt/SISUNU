<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class ModalityPaymentType extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $table = 'modality_payment_type';

    protected $fillable = ['modality_id', 'payment_type_id', 'order', 'amount', 'exist_amount_by_registered', 'check_out', 'state'];

    public function modality(){
        return $this->belongsTo(Modality::class);
    }
}
