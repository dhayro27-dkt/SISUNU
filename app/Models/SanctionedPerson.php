<?php

namespace App\Models;

use App\Casts\CheckStateSanctionedPerson;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class SanctionedPerson extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'document_type_id',
        'document_number',
        'fullname',
        'start_date',
        'end_date',
        'description',
        'file'
    ];

    protected $appends = ['state'];

    protected function fullname(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value),
        );
    }

    public function document_type()
    {
        return $this->belongsTo(DocumentType::class);
    }

    protected $casts = [
        'state' => CheckStateSanctionedPerson::class
    ];

}
