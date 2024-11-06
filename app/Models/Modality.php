<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Modality extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    const CEPREUNU = 'cepreunu';
    const ADMISION = 'admission';

    const IS_RESERVE = 1;
    const IS_NOT_RESERVE = 0;

    protected $fillable = ['code', 'name', 'abbreviature', 'slug', 'university_origin', 'type', 'is_reserve', 'automatic_registration', 'description', 'start_graduation', 'end_graduation', 'state'];

    /**
     * Interact with the user's first name.
     *
     * @param  string  $value
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function name(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value),
        );
    }

    public function modality_enrollment_message()
    {
        return $this->hasMany(ModalityEnrollmentMessage::class);
    }

    public function convocatory_modalities()
    {
        return $this->hasMany(ConvocatoryModality::class);
    }

    public function requirements(){
    	return $this->belongsToMany(Requirement::class)->withPivot('order', 'mandatory', 'required_registration', 'state')->orderByPivot('order');
    }

    public function payment_types(){
    	return $this->belongsToMany(PaymentType::class)->withPivot('order', 'amount', 'amount_by_registered', 'check_out', 'state')->orderByPivot('order');
    }
}
