<?php

namespace App\Models;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use OwenIt\Auditing\Contracts\Auditable;

class School extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = ['code', 'name', 'level', 'state', 'latitude', 'longitude', 'school_type_id', 'ubigeo_id'];
    protected $dates = ['created_at', 'updated_at'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->created_at = $model->freshTimestamp();
        });
        
        static::updating(function ($model) {
            $model->updated_at = $model->freshTimestamp();
        });
    }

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
