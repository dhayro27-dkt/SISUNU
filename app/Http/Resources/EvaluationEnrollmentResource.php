<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EvaluationEnrollmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        if(isset($this->simulacrum_enrollment)) {
            $enrollment = $this->simulacrum_enrollment;
            $modality_name = "";
            $career_name = $enrollment->career->abbreviature;
            $convocatory_name = $enrollment->simulacrum_place->simulacrum->convocatory->name;
            $person = $enrollment->participant->person;
        }else{
            if(isset($this->enrollment)) {
                $enrollment = $this->enrollment;
                $person = $enrollment->postulant->person;
            }
            if(isset($this->cepreunu_enrollment)){
                $enrollment = $this->cepreunu_enrollment;
                $person = $enrollment->student->person;
            }

            $convocatory_modality = $enrollment->convocatory_modality_vacancy->convocatory_modality;
            $convocatory_modality_vacancy = $enrollment->convocatory_modality_vacancy;

            $modality_name = $convocatory_modality->modality->abbreviature;
            $career_name = $convocatory_modality_vacancy->headquarter->name . " - " . $convocatory_modality_vacancy->career->abbreviature;
            $convocatory_name = $convocatory_modality->convocatory->name;
        }

        return [
            'id' => $enrollment->id,
            'exam_code' => $enrollment->exam_code,
            'photo_src' => $person->photo_src ? '/opening/photos/' . $person->id . '/show' : ($person->gender == 'M' ? '/img/man.png' : '/img/women.png'),
            'identification_document' => $person->document_type->abbreviation . " N° " . $person->document_number,
            'fullname' => $person->first_surname . " " . $person->second_surname . " " . $person->name,
            'contact' => $person->cellphone . " / " . $person->phone,
            'convocatory' => $convocatory_name,
            'modality' => $modality_name,
            'career' => $career_name,
            'correct_score' => $this->correct_score_total,
            'incorrect_score' => $this->incorrect_score_total,
            'blank_score' => $this->blank_score_total,
            'academic_aptitude_value' => $this->academic_aptitude_value,
            'score_value' => $this->score_value,
        ];
    }
}
