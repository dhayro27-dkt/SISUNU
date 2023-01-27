<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = ['ask', 'order', 'orientation', 'type', 'type_alternative', 'state'];

    public static function create(array $attributes = []){
    	$order = static::query()->count() + 1;
        $question = static::query()->create([
        	'ask' => $attributes['ask'],
    		'orientation' => $attributes['orientation'],
    		'order' => $order,
    		'type' => $attributes['type'],
    		'type_alternative' => $attributes['type_alternative'],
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

    public function alternatives(){
        return $this->hasMany(Alternative::class);
    }

}
