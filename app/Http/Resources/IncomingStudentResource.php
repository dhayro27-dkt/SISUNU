<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IncomingStudentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        if($this->enrollment) {
            $enrollment = $this->enrollment;
            $person = $enrollment->postulant->person;
        }
        
        if($this->cepreunu_enrollment){
            $enrollment = $this->cepreunu_enrollment;
            $person = $enrollment->student->person;
        }

        $enrollment_id = $this->enrollment_id ? $this->enrollment_id : $this->cepreunu_enrollment_id;
        
        $convocatory_modality = $enrollment->convocatory_modality_vacancy->convocatory_modality;
        $convocatory_modality_vacancy = $enrollment->convocatory_modality_vacancy;

        return [
            'id' => $enrollment_id,
            'convocatory_modality_id' => $convocatory_modality->id,
            'is_reserve' => $convocatory_modality->modality->is_reserve,
            'fsId' => $this->id,
            'photo_src' => $person->photo_src ? '/opening/photos/' . $person->id . '/show' : ($person->gender == 'M' ? '/img/man.png' : '/img/women.png'),
            'file_url' => '/constancies/' . $convocatory_modality->id . '/' . $enrollment_id . '/one-entrance',
            'identification_document' => $person->document_type->abbreviation . " N° " . $person->document_number,
            'fullname' => $person->first_surname . " " . $person->second_surname . " " . $person->name,
            'contact' => $person->cellphone . " / " . $person->phone,
            'convocatory' => $convocatory_modality->convocatory->name,
            'modality' => $convocatory_modality->modality->abbreviature,
            'career' => $convocatory_modality_vacancy->headquarter->name . " - " . $convocatory_modality_vacancy->career->abbreviature,
            'final_score_value' => $this->final_score_value,
            'order_merit_general' => $this->order_merit_general,
            'order_merit_career' => $this->order_merit_career,
            'order_merit_area' => $this->order_merit_area,
            'state_evaluation' => $this->state_evaluation,
            'state_evaluation_value' => $this->state_evaluation_value,
            'state_regulation' => $this->state_regulation,
            'state_regulation_value' => $this->state_regulation_value
        ];
    }
}
