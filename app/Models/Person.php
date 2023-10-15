<?php

namespace App\Models;

use App\Casts\CheckStateSanctionedPerson;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Person extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'document_type_id',
        'document_number',
        'only_one_lastname',
        'first_surname',
        'second_surname',
        'name',
        'civil_status',
        'married_name',
        'gender',
        'country_birth_id',
        'nationality_id',
        'ubigeo_birth_id',
        'birthdate',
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
        'mother_tongue',
        'ethnic_identity',
        'native_language_id',
        'foreign_language_id',
        'photo_src',
        'validated'
    ];

    protected $appends = ['state', 'photo_url'];

    protected function getPhotoUrlAttribute()
    {
        return $this->photo_src ? '/opening/photos/' . $this->id . '/show' : 
                ($this->gender == 'M' ? '/img/man.png' : '/img/women.png');
    }

    protected function first_surname(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value),
        );
    }

    protected function second_surname(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value),
        );
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => mb_strtoupper($value),
        );
    }

    public function questions()
    {
        return $this->belongsToMany(Question::class, 'alternative_person')
            ->withPivot('alternative_id', 'answer_description', 'answer_type')
            ->withTimestamps();
    }

    public function alternatives(){
        return $this->belongsToMany(Alternative::class)->withPivot('question_id', 'answer_description');
    }

    public function enrollments(){
        return $this->hasMany(Enrollment::class);
    }

    public function cepreunu_enrollments(){
        return $this->hasMany(CepreunuEnrollment::class);
    }

    public function simulacrum_enrollments(){  
        return $this->hasMany(SimulacrumEnrollment::class);
    }

    public function disability(){
        return $this->belongsTo(Disability::class);
    }

    public function document_type(){
        return $this->belongsTo(DocumentType::class);
    }

    public function ubigeo_address(){
        return $this->belongsTo(Ubigeo::class, 'ubigeo_address_id', 'id');
    }

    public function country_birth(){
        return $this->belongsTo(Country::class, 'country_birth_id', 'id');
    }

    public function nationality(){
        return $this->belongsTo(Nationality::class, 'nationality_id', 'id');
    }

    public function ubigeo_birth(){
        return $this->belongsTo(Ubigeo::class, 'ubigeo_birth_id', 'id');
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

    public function foreign_language(){
        return $this->belongsTo(ForeignLanguage::class);
    }

    public function native_language(){
        return $this->belongsTo(NativeLanguage::class);
    }

    protected $casts = [
        'state' => CheckStateSanctionedPerson::class
    ];

}
