<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PersonEnrollmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'enrollment_id' => $this->id,
            'person_id' => $this->person->id,
            'document_type_id' => $this->person->document_type_id,
            'document_number' => $this->person->document_number,
            'first_surname' => $this->person->first_surname,
            'second_surname' => $this->person->second_surname,
            'name' => $this->person->name,
            'cellphone' => $this->person->cellphone,
            'phone' => $this->person->phone,
            'email' => $this->person->email,
            'gender' => $this->person->gender,
            'ubigeo_address' => [
                'id' => $this->person->ubigeo_address_id,
                'department_index' => -1,
                'province_index' => -1,
                'district_index' => -1,
                'ubigeo_fullname' => '',
            ],
            'address' => $this->person->address,
            'birthdate' => $this->person->birthdate,
            'civil_status' => $this->person->civil_status,
            'married_name' => $this->person->married_name,
            'country_birth_id' => $this->person->country_birth_id,
            'nationality_id' => $this->person->nationality_id,
            'ubigeo_birth_id' => $this->person->ubigeo_birth_id,
            'ubigeo_code' => $this->person->country_birth_id == 1 ? $this->person->ubigeo_birth->code : null,
            'disabling_condition' => $this->person->disabling_condition,
            'disability_id' => $this->person->disability_id,
            'country_school_id' => $this->person->country_school_id,
            'school_id' => $this->person->school_id,
            'school_type_id' => $this->person->school_type_id,
            'school_code' => $this->person->school_id ? $this->person->school->code : null,
            'school_name' => $this->person->school_name,
            'graduation_year' => $this->person->graduation_year,
            'post_unu' => $this->person->post_unu,
            'post_others' => $this->person->post_others,
            'mother_tongue' => $this->person->mother_tongue,
            'ethnic_identity' => $this->person->ethnic_identity ? $this->person->ethnic_identity : '',
            'native_language_id' => $this->person->native_language_id ? $this->person->native_language_id : '',
            'foreign_language_id' => $this->person->foreign_language_id ? $this->person->foreign_language_id : '',
            'photo_src' => $this->person->photo_src ? env('APP_URL').'/opening/photos/' . $this->person->id . '/show' : ($this->person->gender == 'M' ? env('APP_URL').'/img/man.png' : env('APP_URL').'/img/women.png'),
            'photo_file' => '',
            'requirements' => $this->requirements,
            'validated' => $this->person->validated == 1 ? true : false
        ];
    }
}
