<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Student extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'disabling_condition',
        'disability_id',
        'cellphone',
        'phone',
        'email',
        'ubigeo_address_id',
        'address',
        'graduation_year',
        'country_school_id',
        'school_type_id',
        'school_id',
        'school_name',
        'post_unu',
        'post_others',
        'person_id'
    ];

    // public function questions()
    // {
    //     return $this->belongsToMany(Question::class, 'alternative_person')
    //         ->withPivot('alternative_id', 'answer_description', 'answer_type')
    //         ->withTimestamps();
    // }

    // public function alternatives(){
    //     return $this->belongsToMany(Alternative::class)->withPivot('question_id', 'answer_description');
    // }
    public function person(){
        return $this->belongsTo(Person::class);
    }

    public function cepreunu_enrollments(){
        return $this->hasMany(CepreunuEnrollment::class);
    }

    public function disability(){
        return $this->belongsTo(Disability::class);
    }

    public function ubigeo_address(){
        return $this->belongsTo(Ubigeo::class, 'ubigeo_address_id', 'id');
    }

    public function country_school(){
        return $this->belongsTo(Country::class, 'country_school_id', 'id');
    }

    public function school(){
        return $this->belongsTo(School::class);
    }

    public function school_type(){
        return $this->belongsTo(SchoolType::class);
    }
}
