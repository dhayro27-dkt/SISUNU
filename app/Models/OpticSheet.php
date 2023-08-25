<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpticSheet extends Model
{
    use HasFactory;

    protected $fillable = ['type', 'total', 'path_file', 'exam_id'];

    protected $appends = ['description_type'];

    protected function descriptionType(): Attribute
    {
        return Attribute::make(
            get: fn ($value, $attributes) => $attributes['type'] === 'identification' ? 'HOJAS DE IDENTIFICACION' : ($attributes['type'] === 'answer' ? 'HOJAS DE RESPUESTAS' : ($attributes['type'] === 'key' ? 'HOJAS DE CLAVES' : ''))
        );
    }

    public function identification_sheets()
    {
        return $this->hasMany(IdentificationSheet::class);
    }

    public function answer_sheets()
    {
        return $this->hasMany(AnswerSheet::class);
    }

    public function key_sheets()
    {
        return $this->hasMany(KeySheet::class);
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}
