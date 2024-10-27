<?php

namespace App\Models;

use App\Models\Scopes\PaymentTypeScope;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class PaymentType extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    const TYPE = 'admission';
    const EXONERACION = 4; //EXONERACIÓN

    protected $fillable = ['name', 'type'];
    
    protected static function booted()
    {
        static::addGlobalScope(new PaymentTypeScope);
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value),
        );
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
}
