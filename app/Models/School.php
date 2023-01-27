<?php

namespace App\Models;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class School extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'level', 'state', 'school_type_id', 'ubigeo_id'];

    protected function name(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value),
        );
    }

    public function schoolType(){
        return $this->belongsTo(SchoolType::class);
    }

    public function ubigeo(){
        return $this->belongsTo(Ubigeo::class);
    }
}
