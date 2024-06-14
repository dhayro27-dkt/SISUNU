<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostulantPersonEnrollmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $person = $this->postulant->person;
        $postulant = $this->postulant;

        return [
            'enrollment_id' => $this->id,
            'person_id' => $person->id,
            'postulant_id' => $postulant->id,
            'document_type_id' => $person->document_type_id,
            'document_number' => $person->document_number,
            'first_surname' => $person->first_surname,
            'second_surname' => $person->second_surname,
            'name' => $person->name,
            'cellphone' => $postulant->cellphone,
            'phone' => $postulant->phone,
            'email' => $postulant->email,
            'gender' => $person->gender,
            'ubigeo_address' => [
                'id' => $postulant->ubigeo_address_id,
                'department_index' => -1,
                'province_index' => -1,
                'district_index' => -1,
                'ubigeo_fullname' => '',
            ],
            'address' => $postulant->address,
            'birthdate' => $person->birthdate,
            'civil_status' => $person->civil_status,
            'married_name' => $person->married_name,
            'country_birth_id' => $person->country_birth_id,
            'nationality_id' => $person->nationality_id,
            'ubigeo_birth_id' => $person->ubigeo_birth_id,
            'ubigeo_code' => $person->country_birth_id == 1 ? $person->ubigeo_birth->code : null,
            'disabling_condition' => $postulant->disabling_condition,
            'disability_id' => $postulant->disability_id,
            'country_school_id' => $postulant->country_school_id,
            'school_id' => $postulant->school_id,
            'school_type_id' => $postulant->school_type_id,
            'school_code' => $postulant->school_id ? $postulant->school->code : null,
            'school_name' => $postulant->school_name,
            'graduation_year' => $postulant->graduation_year,
            'post_unu' => $postulant->post_unu,
            'post_others' => $postulant->post_others,
            'mother_tongue' => $person->mother_tongue,
            'ethnic_identity' => $person->ethnic_identity ? $person->ethnic_identity : '',
            'native_language_id' => $person->native_language_id ? $person->native_language_id : '',
            'foreign_language_id' => $person->foreign_language_id ? $person->foreign_language_id : '',
            'photo_src' => $person->photo_src ? '/opening/photos/' . $person->id . '/show' : ($person->gender == 'M' ? '/img/man.png' : '/img/women.png'),
            'photo_file' => '',
            'requirements' => $this->requirements,
            'validated' => $person->validated == 1 ? true : false
        ];
    }
}
