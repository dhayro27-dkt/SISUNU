<?php

namespace App\Http\Resources;

use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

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
            $tempFilePath = Storage::disk('local')->path('temp/fotos/' . $name . '.jpg');

            $route = $this->convocatory_modality->convocatory->process->year_study . '/fotos';
            $file_photo =  $route . '/' . $name . '.jpg';

            $photoFilePath = Storage::disk('archivos')->path($file_photo);
            // dd($file_photo);
            
            if (File::exists($tempFilePath)) {

                if($this->person->photo_src) {
                    Storage::disk('archivos')->delete($this->person->photo_src);
                }

                $this->person->photo_src = $file_photo;
                $this->person->save();
                
                $enrollment = Enrollment::find($this->id);
                $enrollment->updated_photo = 1;
                $enrollment->save();

                File::move($tempFilePath, $photoFilePath);
            }
        }

        $registration_finished = $this->convocatory_modality->convocatory->process->state;;

        $classState = 'justify-content-center';
        if($this->state == 2 || ($this->state == 1 && $registration_finished)){
            $classState = 'justify-content-between';
        }

        return [
            'id' => $this->id,
            'updated_photo' => $this->updated_photo,
            'photo_src' => $this->person->photo_src ? '/opening/photos/' . $this->person->id . '/show' : ($this->person->gender == 'M' ? '/img/man.png' : '/img/women.png'),
            'file_url' => route('enrollment.form.generate', $this->code),
            'file_url_scanning' => route('enrollment.form.scanning', $this->code),
            'identification_document' => $this->person->document_type->abbreviation . " N° " . $this->person->document_number,
            'fullname' => $this->person->first_surname . " " . $this->person->second_surname . " " . $this->person->name,
            'contact' => $this->person->cellphone . " / " . $this->person->phone,
            'graduation_year' => $this->person->graduation_year,
            'studied_university_value' => $this->studied_university_value,
            'convocatory' => $this->convocatory_modality->convocatory->name,
            'modality' => $this->convocatory_modality->modality->abbreviature,
            'career' => $this->convocatory_modality_vacancy->headquarter->name . " - " . $this->convocatory_modality_vacancy->career->abbreviature,
            'exam_place' => $this->convocatory_modality_place->exam_place->name,
            'user' => $this->user ? $this->user->fullname : '',
            'state' => $this->state,
            'classState' => $classState,
            'registration_finished' => $registration_finished,
            'scanning' => $this->file ? true : false
        ];
    }
}
