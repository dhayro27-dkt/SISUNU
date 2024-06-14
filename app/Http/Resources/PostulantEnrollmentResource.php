<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostulantEnrollmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $postulant = $this->postulant;
        $person = $postulant->person;

        return [
            'document_type_id' => $person->document_type_id,
            'document_type' => $person->document_type->abbreviation,
            'document_number' => $person->document_number,
            'first_surname' => $person->first_surname,
            'second_surname' => $person->second_surname,
            'name' => $person->name,
            'cellphone' => $postulant->cellphone,
            'phone' => $postulant->phone,
            'email' => $postulant->email,
            'gender' => $postulant->gender == 'M' ? 'Masculino' : 'Femenino',
            'ubigeo_address' => $postulant->ubigeo_address->department . " / " . $postulant->ubigeo_address->province . " / " . $postulant->ubigeo_address->district,
            'address' => $postulant->address,
            'birthdate' => $person->birthdate,
            'civil_status' => $person->civil_status,
            'married_name' => $person->married_name,
            'country_birth' => $person->country_birth->name,
            'nationality' => $person->nationality->name,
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
            'university_origin' => 0,
            'cycle' => $this->cycle,
            'university_type' => $this->university_type,
            'university' => $this->university,
            'convocatory_modality_id' => $this->convocatory_modality_id,
            'payment_type_id' => $this->payment_type_id,
            'convocatory_modality_place_id' => $this->convocatory_modality_place_id,
            'preparation' => $this->preparation,
            'description' => $this->description,
            'headquarter_id' => $this->convocatory_modality_vacancy->headquarter_id,
            'convocatory_modality_vacancy_id' => $this->convocatory_modality_vacancy_id,
        ];
    }
}
