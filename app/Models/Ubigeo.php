<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Ubigeo extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    const TYPE_ONE = 'reniec';
    const TYPE_TWO = 'inei';

    protected $fillable = ['code', 'department', 'province', 'district', 'type'];

    protected $appends = ['department_code', 'province_code'];
    // mb_convert_case(mb_strtoupper($value), MB_CASE_TITLE, "UTF-8") // ejemplo: Coronel Portillo

    protected function department(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value),
        );
    }

    protected function province(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value),
        );
    }


    protected function district(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value),
        );
    }

    protected function departmentCode(): Attribute
    {
        return new Attribute(
            get: fn ($value, $attributes) => substr($attributes['code'], 0, 2),
        );
    }

    protected function provinceCode(): Attribute
    {
        return new Attribute(
            get: fn ($value, $attributes) => substr($attributes['code'], 0, 4),
        );
    }
}
