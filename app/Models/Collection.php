<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use OwenIt\Auditing\Contracts\Auditable;

class Collection extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    const OFFICE_DA = 1;//Dirección de Admisión 

    protected $fillable = [
        'description', 'ruc', 'class_code', 'type_currency', 'date_process', 'collection_account', 'data_headboard', 'total_records',
        'total_payments', 'total_deposits', 'total_arrears', 'data_totals', 'file_url', 'total_validated', 'office_id'
    ];

    protected $appends = ['percentage'];

    protected function percentage(): Attribute
    {
        return Attribute::make(
            get: fn ($value, $attributes) => floor(($attributes['total_validated']/$attributes['total_records'])*100)
        );
    }

    public function collection_details(){
        return $this->hasMany(CollectionDetail::class);
    }

}
