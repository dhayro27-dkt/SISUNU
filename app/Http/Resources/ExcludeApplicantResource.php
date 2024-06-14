<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExcludeApplicantResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        if(isset($this->postulant)) {
            $post = $this->postulant;
            $person = $post->person;
        }else if(isset($this->student)) {
            $post = $this->student;
            $person = $post->person;
        }
        
        $convocatory_modality = $this->convocatory_modality_vacancy->convocatory_modality;
        $convocatory_modality_vacancy = $this->convocatory_modality_vacancy;

        return [
            'id' => $this->id,
            'exam_code' => $this->exam_code,
            'photo_src' => $person->photo_src ? '/opening/photos/' . $person->id . '/show' : ($person->gender == 'M' ? '/img/man.png' : '/img/women.png'),
            'identification_document' => $person->document_type->abbreviation . " N° " . $person->document_number,
            'fullname' => $person->first_surname . " " . $person->second_surname . " " . $person->name,
            'contact' => $post->cellphone . " / " . $post->phone,
            'convocatory' => $convocatory_modality->convocatory->name,
            'modality' => $convocatory_modality->modality->abbreviature,
            'career' => $convocatory_modality_vacancy->headquarter->name . " - " . $convocatory_modality_vacancy->career->abbreviature,
            'withdrawal_reason' => $this->withdrawal_reason,
        ];
    }
}
