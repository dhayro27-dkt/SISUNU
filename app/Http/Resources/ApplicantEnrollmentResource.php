<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ApplicantEnrollmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $student = $this->student;
        $person = $student->person;

        $birthdate = Carbon::parse($person->birthdate)->format('d-m-Y');

        $img = md5($this->exam_code) . ".jpg";
        $convocatory = $this->convocatory_modality_vacancy->convocatory_modality->convocatory;
        $imagePath = $convocatory->process->year_study . "/cepreunu/fotos/" . $img;

        $bool = false;
        if (Storage::disk('archivos')->exists($imagePath)) {
            $bool = true;
        }

        return [
            'person_id' => $person->id,
            'document_type_id' => $person->document_type_id,
            'document_type' => $person->document_type->abbreviation,
            'document_number' => $person->document_number,
            'first_surname' => $person->first_surname,
            'second_surname' => $person->second_surname,
            'name' => $person->name,
            'cellphone' => $student->cellphone,
            'phone' => $student->phone,
            'email' => $student->email,
            'gender' => $student->gender == 'M' ? 'MASCULINO' : 'FEMENINO',
            'ubigeo_address' => $student->ubigeo_address->department . " / " . $student->ubigeo_address->province . " / " . $student->ubigeo_address->district,
            'address' => $student->address,
            'birthdate' => $birthdate,
            'civil_status' => $person->civil_status,
            'married_name' => $person->married_name,
            'country_birth' => $person->country_birth->name,
            'nationality' => $person->nationality->name,
            'ubigeo_birth_id' => $person->ubigeo_birth_id,
            'ubigeo_birth_code' => $person->country_birth_id == 1 ? $person->ubigeo_birth->code : null,
            'ubigeo_birth' => $person->ubigeo_birth->department . " / " . $person->ubigeo_birth->province . " / " . $person->ubigeo_birth->district,
            'disabling_condition' => $student->disabling_condition,
            'disability_id' => $student->disability_id,
            'disability' => $student->disability_id ? $student->disability->description : 'NINGUNO',
            'country_school_id' => $student->country_school_id,
            'school_id' => $student->school_id,
            'school_type_id' => $student->school_type_id,
            'school_type_name' => $student->school_type_id ? $student->school_type->name : $student->school->schoolType->name,
            'school_code' => $student->school_id ? $student->school->code : null,
            'school_name' => $student->school_id ? $student->school->name : $student->school_name,
            'ubigeo_school' => $student->school_id ? $student->country_school->name . ' / ' . $student->school->ubigeo->department . " / " . $student->school->ubigeo->province . " / " . $student->school->ubigeo->district : $student->school_name,
            'graduation_year' => $student->graduation_year,
            'post_unu' => $student->post_unu,
            'post_others' => $student->post_others,
            'mother_tongue' => $person->mother_tongue,
            'ethnic_identity' => $person->ethnic_identity ? $person->ethnic_identity : '',
            'native_language_id' => $person->native_language_id ? $person->native_language_id : '',
            'foreign_language_id' => $person->foreign_language_id ? $person->foreign_language_id : '',
            'photo_src' => $bool ? '/opening/photos/' . $convocatory->id . '/' . $this->exam_code . '/show-cepreunu' : ($person->gender == 'M' ? '/img/man.png' : '/img/women.png'),
            'photo_file' => '',
            'exam_code' => $this->exam_code,
            'university_origin' => $this->convocatory_modality_vacancy->convocatory_modality->modality->university_origin,
            'cycle' => $this->cycle,
            'university_type' => $this->university_type,
            'university' => $this->university,
            'convocatory_modality_id' => $this->convocatory_modality_id,
            'convocatory_modality_place_id' => $this->convocatory_modality_place_id,
            'preparation' => 'CEPREUNU',
            'description' => $this->description,
            'headquarter_id' => $this->convocatory_modality_vacancy->headquarter_id,
            'convocatory_modality_vacancy_id' => $this->convocatory_modality_vacancy_id,
            'headquarter_name' => $this->convocatory_modality_vacancy->headquarter->name,
            'career_name' => $this->convocatory_modality_vacancy->career->name,
            'modality_name' => $this->convocatory_modality_vacancy->convocatory_modality->modality->name,
            'convocatory_modality_place_name' => $this->convocatory_modality_place->place->name,
        ];
    }
}
