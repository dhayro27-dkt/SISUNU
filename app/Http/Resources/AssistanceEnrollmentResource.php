<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AssistanceEnrollmentResource extends JsonResource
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
            $person = $enrollment->participant->person;
            $modality_name = "";
            $career_name = $enrollment->career->name;
        }else{
            if(isset($this->enrollment)){
                $enrollment = $this->enrollment;
                $person = $enrollment->postulant->person;
            }
            if(isset($this->cepreunu_enrollment)){
                $enrollment = $this->cepreunu_enrollment;
                $person = $enrollment->student->person;
            }

            $convocatory_modality = $enrollment->convocatory_modality_vacancy->convocatory_modality;
            $convocatory_modality_vacancy = $enrollment->convocatory_modality_vacancy;

            $modality_name = $convocatory_modality->modality->name;
            $career_name = $convocatory_modality_vacancy->headquarter->name . " - " . $convocatory_modality_vacancy->career->abbreviature;
        }
        

        return [
            'id' => $enrollment->id,
            'exam_code' => $enrollment->exam_code,
            'photo_src' => $person->photo_src ? '/api/photos/' . $person->id . '/show' : ($person->gender == 'M' ? '/img/man.png' : '/img/women.png'),
            'fullname' => $person->first_surname . " " . $person->second_surname . " " . $person->name,
            'modality' => $modality_name,
            'career' => $career_name,
            'pavilion' => $this->classroom->floor->pavilion->number,
            'floor' => $this->classroom->floor->number,
            'classroom' => $this->classroom->number,
            'desk' => $this->number,
        ];
    }
}
