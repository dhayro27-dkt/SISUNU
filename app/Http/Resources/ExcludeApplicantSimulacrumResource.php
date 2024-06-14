<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExcludeApplicantSimulacrumResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $person = $this->participant->person;

        return [
            'id' => $this->id,
            'exam_code' => $this->exam_code,
            'photo_src' => $person->photo_src ? '/opening/photos/' . $person->id . '/show' : ($person->gender == 'M' ? '/img/man.png' : '/img/women.png'),
            'identification_document' => $person->document_type->abbreviation . " N° " . $person->document_number,
            'fullname' => $person->first_surname . " " . $person->second_surname . " " . $person->name,
            'contact' => $this->participant->cellphone . " / " . $this->participant->phone,
            'convocatory' => $this->simulacrum_place->simulacrum->convocatory->name,
            'career' => $this->career->abbreviature,
            'withdrawal_reason' => $this->withdrawal_reason,
        ];
    }
}
