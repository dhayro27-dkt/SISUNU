<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Petitioner extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = ['document_type_id', 'document_number', 'fullname', 'description', 'payment_type_id', 'convocatory_modality_id'];

    protected function fullname(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value),
        );
    }

    public function document_type(){
        return $this->belongsTo(DocumentType::class);
    }

    public function payment_type(){
        return $this->belongsTo(PaymentType::class);
    }
}
