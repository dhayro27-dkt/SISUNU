<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Career extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = ['code', 'name', 'abbreviature', 'minimum_score', 'area_id'];

    protected function name(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value),
        );
    }

    protected function abbreviature(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value),
        );
    }

    public function area(){
        return $this->belongsTo(Area::class);
    }

    public function headquarters() {
        return $this->belongsToMany(Headquarter::class, 'career_headquarter');
    }

    public function process_vacancies(){
        return $this->hasMany(ProcessVacancy::class);
    }
}
