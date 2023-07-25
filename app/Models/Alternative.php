<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Alternative extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'choice', 'mode', 'order', 'mode', 'state', 'other_question_id', 'question_id'
    ];

    protected $appends = ['exist_other_question'];

    public static function create(array $attributes = []){
        $question_id = $attributes['question_id'];
    	$order = static::query()->where('question_id', $question_id)->count() + 1;
        $question = static::query()->create([
        	'choice' => $attributes['choice'],
    		'order' => $order,
    		'mode' => $attributes['mode'],
    		'other_question_id' => $attributes['other_question_id'] ? $attributes['other_question_id'] : null,
    		'question_id' => $question_id,
        ]);
        return $question;
    }

    /**
     * Interact with the user's first name.
     *
     * @param  string  $value
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function choice(): Attribute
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

    public function otherQuestion(){
        return $this->belongsTo(Question::class, 'other_question_id');
    }

    public function question(){
        return $this->belongsTo(Question::class);
    }

    protected function existOtherQuestion(): Attribute
    {
        return new Attribute(
            get: fn ($value, $attributes) => ($attributes['other_question_id'] ? true : false),
        );
    }
}
