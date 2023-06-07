<?php

namespace App\Http\Resources;

use App\Models\SimulacrumEnrollment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class SimulacrumEnrollmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        if($this->person->photo_src){
            $name = md5($this->person->document_number);
            $tempFilePath = Storage::disk('local')->path('temp/' . $name . '.jpg');

            $route = $this->simulacrum_place->simulacrum->convocatory->process_id . '/fotos';
            $file_photo =  $route . '/' . $name . '.jpg';

            $photoFilePath = Storage::disk('archivos')->path($file_photo);
            // dd($file_photo);
            
            if (File::exists($tempFilePath)) {

                if($this->person->photo_src) {
                    Storage::disk('archivos')->delete($this->person->photo_src);
                }

                $this->person->photo_src = $file_photo;
                $this->person->save();

                File::move($tempFilePath, $photoFilePath);
            }
        }

        return [
            'id' => $this->id,
            'updated_photo' => $this->updated_photo,
            'photo_src' => $this->person->photo_src ? '/opening/photos/' . $this->person->id . '/show' : ($this->person->gender == 'M' ? '/img/man.png' : '/img/women.png'),
            'file_url' => '/enrollments/simulacrums/forms/' . $this->code,
            'identification_document' => $this->person->document_type->abbreviation . " N° " . $this->person->document_number,
            'fullname' => $this->person->first_surname . " " . $this->person->second_surname . " " . $this->person->name,
            'contact' => $this->person->cellphone . " / " . $this->person->phone,
            'career' => $this->career->abbreviature,
            'exam_place' => $this->simulacrum_place->exam_place->name,
            'state' => $this->state
        ];
    }
}
