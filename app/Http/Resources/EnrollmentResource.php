<?php

namespace App\Http\Resources;

use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\File;

class EnrollmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        if($this->updated_photo == 0){
            $name = md5($this->person->document_number);
            $tempFilePath = storage_path('app').'/temp/photos/' . $name . '.jpg';
            $photoFilePath = storage_path('app').'/photos/' . $name . '.jpg';

            if (File::exists($tempFilePath)) {
                $this->person->photo_src = $name . '.jpg';
                $this->person->save();
                
                $enrollment = Enrollment::find($this->id);
                $enrollment->updated_photo = 1;
                $enrollment->save();

                File::move($tempFilePath, $photoFilePath);
            }
        }

        $photo = $this->person->photo_src ? explode('.', $this->person->photo_src) : [];

        return [
            'id' => $this->id,
            'updated_photo' => $this->updated_photo,
            'photo_src' => $photo ? env('APP_URL').'/opening/photos/' . $photo[0] . '/show' : ($this->person->gender == 'M' ? env('APP_URL').'/img/man.png' : env('APP_URL').'/img/women.png'),
            'ficha_url' => null,
            'identification_document' => $this->person->document_type->abbreviation . " N° " . $this->person->document_number,
            'fullname' => $this->person->first_surname . " " . $this->person->second_surname . " " . $this->person->name,
            'contact' => $this->person->cellphone . " / " . $this->person->phone,
            'convocatory' => $this->convocatory_modality->convocatory->name,
            'modality' => $this->convocatory_modality->modality->abbreviature,
            'career' => $this->convocatory_modality_vacancy->headquarter->name . " - " . $this->convocatory_modality_vacancy->career->abbreviature,
            'exam_place' => $this->convocatory_modality_place->exam_place->name,
            'state' => $this->state
        ];
    }
}
