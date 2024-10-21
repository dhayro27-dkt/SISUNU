<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplicantPersonEnrollmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $person = $this->student->person;
        $student = $this->student;

        return [
            'enrollment_id' => $this->id,
            'person_id' => $person->id,
            'student_id' => $student->id,
            'document_type_id' => $person->document_type_id,
            'document_number' => $person->document_number,
            'first_surname' => $person->first_surname,
            'second_surname' => $person->second_surname,
            'name' => $person->name,
            'cellphone' => $student->cellphone,
            'phone' => $student->phone,
            'email' => $student->email,
            'gender' => $person->gender,
            'ubigeo_address' => [
                'id' => $student->ubigeo_address_id,
                'department_index' => -1,
                'province_index' => -1,
                'district_index' => -1,
                'ubigeo_fullname' => '',
            ],
            'address' => $student->address,
            'birthdate' => $person->birthdate,
            'civil_status' => $person->civil_status,
            'married_name' => $person->married_name,
            'country_birth_id' => $person->country_birth_id,
            'nationality_id' => $person->nationality_id,
            'ubigeo_birth_id' => $person->ubigeo_birth_id,
            'ubigeo_code' => $person->country_birth_id == 1 ? $person->ubigeo_birth->code : null,
            'disabling_condition' => $student->disabling_condition,
            'disability_id' => $student->disability_id,
            'country_school_id' => $student->country_school_id,
            'school_id' => $student->school_id,
            'school_type_id' => $student->school_type_id,
            'school_code' => $student->school_id ? $student->school->code : null,
            'school_name' => $student->school_name,
            'graduation_year' => $student->graduation_year,
            'post_unu' => $student->post_unu,
            'post_others' => $student->post_others,
            'mother_tongue' => $person->mother_tongue,
            'ethnic_identity' => $person->ethnic_identity ? $person->ethnic_identity : '',
            'native_language_id' => $person->native_language_id ? $person->native_language_id : '',
            'foreign_language_id' => $person->foreign_language_id ? $person->foreign_language_id : '',
            'photo_src' => $person->photo_src ? '/opening/photos/' . $person->id . '/show' : ($person->gender == 'M' ? '/img/man.png' : '/img/women.png'),
            'photo_file' => '',
            'validated' => $person->validated == 1 ? true : false
        ];
    }
}
