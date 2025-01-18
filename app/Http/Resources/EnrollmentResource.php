<?php

namespace App\Http\Resources;

use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;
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
        $postulant = $this->postulant;
        $person = $postulant->person;

        if($this->updated_photo == 0){
            $name = md5($person->document_number);
            $tempFilePath = Storage::disk('local')->path('temp/fotos/' . $name . '.jpg');

            $route = $this->convocatory_modality->convocatory->process->year_study . '/fotos';
            $file_photo =  $route . '/' . $name . '.jpg';

            $photoFilePath = Storage::disk('archivos')->path($file_photo);
            // dd($file_photo);
            
            if (File::exists($tempFilePath)) {

                if($person->photo_src) {
                    Storage::disk('archivos')->delete($person->photo_src);
                }

                $person->photo_src = $file_photo;
                $person->save();
                
                $enrollment = Enrollment::find($this->id);
                $enrollment->updated_photo = 1;
                $enrollment->save();

                File::move($tempFilePath, $photoFilePath);
            }
        }

        $registration_finished = $this->convocatory_modality->convocatory->process->state;
        $user = Auth::user();
        
        $classState = 'justify-content-center';
        if($this->state == 2 || ($this->state == 1 && ($user->hasPermissionTo('update_postulants') || $user->hasPermissionTo('view_deposits_postulants') || $user->hasPermissionTo('update_careers_postulants')))){
            $classState = 'justify-content-between';
        }

        return [
            'id' => $this->id,
            'updated_photo' => $this->updated_photo,
            'photo_src' => $person->photo_src ? '/opening/photos/' . $person->id . '/show' : ($person->gender == 'M' ? '/img/man.png' : '/img/women.png'),
            'file_url' => route('enrollment.form.generate', $this->code),
            'file_url_scanning' => route('enrollment.form.scanning', $this->code),
            'identification_document' => $person->document_type->abbreviation . " N° " . $person->document_number,
            'fullname' => $person->first_surname . " " . $person->second_surname . " " . $person->name,
            'contact' => $postulant->cellphone . " / " . $postulant->phone,
            'graduation_year' => $postulant->graduation_year,
            'studied_university_value' => $this->studied_university_value,
            'convocatory' => $this->convocatory_modality->convocatory->process->name . ' - ' . $this->convocatory_modality->convocatory->name,
            'modality' => $this->convocatory_modality->modality->abbreviature,
            'career' => $this->convocatory_modality_vacancy->headquarter->name . " - " . $this->convocatory_modality_vacancy->career->abbreviature,
            'career_abbreviation' => $this->getInitialsFromText($this->convocatory_modality_vacancy->headquarter->name) . " - " . $this->convocatory_modality_vacancy->career->abbreviature,
            'exam_place' => $this->convocatory_modality_place->exam_place->name,
            'user_id' => $this->user_id,
            'user' => $this->user ? $this->user->fullname : '',
            'user_abbreviation' => $this->user ? $this->getInitialsFromText($this->user->fullname) : '',
            'state' => $this->state,
            'classState' => $classState,
            'registration_finished' => $registration_finished,
            'scanning' => $this->file ? true : false,
            'user_auth' => auth()->id(),
        ];
    }

    function getInitialsFromText($text) {
        $words = explode(' ', $text);
        $initials = '';
    
        foreach ($words as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }
    
        return $initials;
    }
}
