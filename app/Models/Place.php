<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use OwenIt\Auditing\Contracts\Auditable;

class Place extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = ['name'];
    // mb_convert_case(mb_strtoupper($value), MB_CASE_TITLE, "UTF-8")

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

    public function convocatory_modality_places(){
        return $this->hasMany(ConvocatoryModalityPlace::class, 'exam_place_id');
    }

    public function simulacrum_places(): HasMany
    {
        return $this->hasMany(SimulacrumPlace::class, 'exam_place_id');
    }

}
