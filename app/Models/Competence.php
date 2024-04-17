<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Competence extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = ['name', 'denomination', 'order', 'competence_model_id', 'state'];

    public static function create(array $attributes = []){
        $competence_model_id = $attributes['competence_model_id'];
    	$order = static::query()->where('competence_model_id', $competence_model_id)->count() + 1;
        $competence = static::query()->create([
        	'name' => $attributes['name'],
            'denomination' => $attributes['denomination'],
    		'order' => $order,
    		'competence_model_id' => $competence_model_id,
        ]);
        return $competence;
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value),
        );
    }

    protected function denomination(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value),
        );
    }

    public function competence_model(){
        return $this->belongsTo(CompetenceModel::class);
    }

    public function courses(){
        return $this->belongsToMany(Course::class);
    }
}
