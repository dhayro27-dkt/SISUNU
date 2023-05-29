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
        return [
            'document_type_id' => $this->person->document_type_id,
            'document_type' => $this->person->document_type->abbreviation,
            'document_number' => $this->person->document_number,
            'first_surname' => $this->person->first_surname,
            'second_surname' => $this->person->second_surname,
            'name' => $this->person->name,
            'cellphone' => $this->person->cellphone,
            'phone' => $this->person->phone,
            'email' => $this->person->email,
            'gender' => $this->person->gender == 'M' ? 'Masculino' : 'Femenino',
            'ubigeo_address' => $this->person->ubigeo_address->department . " / " . $this->person->ubigeo_address->province . " / " . $this->person->ubigeo_address->district,
            'address' => $this->person->address,
            'birthdate' => $this->person->birthdate,
            'civil_status' => $this->person->civil_status,
            'married_name' => $this->person->married_name,
            'country_birth' => $this->person->country_birth->name,
            'nationality' => $this->person->nationality->name,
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
