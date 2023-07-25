<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Question extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = ['ask', 'order', 'orientation', 'type', 'type_alternative', 'mode', 'inscription_type', 'state'];

    public static function create(array $attributes = []){
    	$order = static::query()->count() + 1;
        $question = static::query()->create([
        	'ask' => $attributes['ask'],
    		'orientation' => $attributes['orientation'],
    		'order' => $order,
    		'type' => $attributes['type'],
    		'type_alternative' => $attributes['type_alternative'],
    		'inscription_type' => $attributes['inscription_type'],
    		'mode' => $attributes['mode'],
    		'state' => $attributes['state'],
        ]);
        return $question;
    }

    /**
     * Interact with the user's first name.
     *
     * @param  string  $value
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function ask(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value),
        );
    }

    protected function mode(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => implode(',', $value),
            get: fn ($value) => explode(',', $value),
        );
    }

    public function alternatives(){
        return $this->hasMany(Alternative::class)->orderBy('order');
    }

    public function people()
    {
        return $this->belongsToMany(Person::class, 'alternative_person')
            ->withPivot('alternative_id', 'answer_description', 'answer_type')
            ->withTimestamps();
    }

}
