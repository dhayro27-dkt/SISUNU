<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CepreunuApplicantResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $person = $this->student->person;
        $convocatory_modality_vacancy = $this->convocatory_modality_vacancy;
        $convocatory_modality = $convocatory_modality_vacancy->convocatory_modality;
        $convocatory = $convocatory_modality->convocatory;

        $img = md5($this->exam_code) . ".jpg";
        $imagePath = $convocatory->process->year_study . "/cepreunu/fotos/" . $img;

        $bool = false;
        if (Storage::disk('archivos')->exists($imagePath)) {
            $bool = true;
        }

        return [
            'id' => $this->id,
            'photo_src' => $bool ? '/opening/photos/' . $convocatory->id . '/' . $this->exam_code . '/show-cepreunu' : ($person->gender == 'M' ? '/img/man.png' : '/img/women.png'),
            'identification_document' => $person->document_type->abbreviation . " N° " . $person->document_number,
            'fullname' => $person->first_surname . " " . $person->second_surname . " " . $person->name,
            'graduation_year' => $this->student->graduation_year,
            'contact' => $this->student->cellphone . " / " . $this->student->phone,
            'convocatory' => $convocatory->name,
            'convocatory_state' => $convocatory->cepreunu_state,
            'modality' => $convocatory_modality->modality->abbreviature,
            'career' => $convocatory_modality_vacancy->headquarter->name . " - " . $convocatory_modality_vacancy->career->abbreviature,
            'exam_place' => $this->convocatory_modality_place->exam_place->name,
            'state' => $this->state
        ];
    }
}
