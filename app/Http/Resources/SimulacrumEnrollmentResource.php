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
        $person = $this->participant->person;
        
        $name = md5($person->document_number);
        $tempFilePath = Storage::disk('local')->path('temp/fotos/' . $name . '.jpg');
        
        if (File::exists($tempFilePath)) {

            $route = $this->simulacrum_place->simulacrum->convocatory->process->year_study . '/fotos';
            $file_photo =  $route . '/' . $name . '.jpg';
    
            $photoFilePath = Storage::disk('archivos')->path($file_photo);

            if($person->photo_src) {
                Storage::disk('archivos')->delete($person->photo_src);
            }

            $person->photo_src = $file_photo;
            $person->save();

            File::move($tempFilePath, $photoFilePath);
        }

        $convocatory = $this->simulacrum_place->simulacrum->convocatory;
        $process = $convocatory->process;

        return [
            'id' => $this->id,
            'updated_photo' => $this->updated_photo,
            'photo_src' => $person->photo_src ? '/opening/photos/' . $person->id . '/show' : ($person->gender == 'M' ? '/img/man.png' : '/img/women.png'),
            'file_url' => '/enrollments/simulacrums/forms/' . $this->code,
            'identification_document' => $person->document_type->abbreviation . " N° " . $person->document_number,
            'fullname' => $person->first_surname . " " . $person->second_surname . " " . $person->name,
            'contact' => $this->participant->cellphone . " / " . $this->participant->phone,
            'process_name' => $process->name,
            'convocatory_name' => $process->name . ' - ' . $convocatory->name,
            'career' => $this->career->abbreviature,
            'exam_place' => $this->simulacrum_place->exam_place->name,
            'state' => $this->state
        ];
    }
}
