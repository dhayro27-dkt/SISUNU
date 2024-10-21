<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostulantEnrollmentResource extends JsonResource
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

        $deposits = [];
        $deposits_total = 0;

        foreach($this->deposits as $d)
        {
            $date = new DateTime($d->payment_date);
            $payment_date = $date->format('d-m-Y');
            $amount_deposited = number_format($d->amount_deposited, 2);
            $deposits_total += floatval($d->amount_deposited);

            $deposits[] = [
                'id' => $d->id,
                'payment_concept' => $d->payment_concept->description,
                'payment_entity_name' => $d->account->paymentEntity->name,
                'account_value' => $d->account->value,
                'payment_date' => $payment_date,
                'amount_deposited' => $amount_deposited
            ];
        }

        $deposits_total = number_format($deposits_total, 2);

        $birthdate = Carbon::parse($person->birthdate)->format('d-m-Y');

        return [
            'person_id' => $person->id,
            'document_type_id' => $person->document_type_id,
            'document_type' => $person->document_type->abbreviation,
            'document_number' => $person->document_number,
            'first_surname' => $person->first_surname,
            'second_surname' => $person->second_surname,
            'name' => $person->name,
            'cellphone' => $postulant->cellphone,
            'phone' => $postulant->phone,
            'email' => $postulant->email,
            'gender' => $postulant->gender == 'M' ? 'MASCULINO' : 'FEMENINO',
            'ubigeo_address' => $postulant->ubigeo_address->department . " / " . $postulant->ubigeo_address->province . " / " . $postulant->ubigeo_address->district,
            'address' => $postulant->address,
            'birthdate' => $birthdate,
            'civil_status' => $person->civil_status,
            'married_name' => $person->married_name,
            'country_birth' => $person->country_birth->name,
            'nationality' => $person->nationality->name,
            'ubigeo_birth_id' => $person->ubigeo_birth_id,
            'ubigeo_birth_code' => $person->country_birth_id == 1 ? $person->ubigeo_birth->code : null,
            'ubigeo_birth' => $person->ubigeo_birth->department . " / " . $person->ubigeo_birth->province . " / " . $person->ubigeo_birth->district,
            'disabling_condition' => $postulant->disabling_condition,
            'disability_id' => $postulant->disability_id,
            'disability' => $postulant->disability_id ? $postulant->disability->description : 'NINGUNO',
            'country_school_id' => $postulant->country_school_id,
            'school_id' => $postulant->school_id,
            'school_type_id' => $postulant->school_type_id,
            'school_type_name' => $postulant->school_type_id ? $postulant->school_type->name : $postulant->school->schoolType->name,
            'school_code' => $postulant->school_id ? $postulant->school->code : null,
            'school_name' => $postulant->school_id ? $postulant->school->name : $postulant->school_name,
            'ubigeo_school' => $postulant->school_id ? $postulant->country_school->name . ' / ' . $postulant->school->ubigeo->department . " / " . $postulant->school->ubigeo->province . " / " . $postulant->school->ubigeo->district : $postulant->school_name,
            'graduation_year' => $postulant->graduation_year,
            'post_unu' => $postulant->post_unu,
            'post_others' => $postulant->post_others,
            'mother_tongue' => $person->mother_tongue,
            'ethnic_identity' => $person->ethnic_identity ? $person->ethnic_identity : '',
            'native_language_id' => $person->native_language_id ? $person->native_language_id : '',
            'foreign_language_id' => $person->foreign_language_id ? $person->foreign_language_id : '',
            'photo_src' => $person->photo_src ? '/opening/photos/' . $person->id . '/show' : ($person->gender == 'M' ? '/img/man.png' : '/img/women.png'),
            'photo_file' => '',
            'exam_code' => $this->exam_code,
            'university_origin' => $this->convocatory_modality->modality->university_origin,
            'cycle' => $this->cycle,
            'university_type' => $this->university_type,
            'university' => $this->university,
            'convocatory_modality_id' => $this->convocatory_modality_id,
            'payment_type_id' => $this->payment_type_id,
            'convocatory_modality_place_id' => $this->convocatory_modality_place_id,
            'preparation' => $this->preparation,
            'description' => $this->description,
            'headquarter_id' => $this->convocatory_modality_vacancy->headquarter_id,
            'convocatory_modality_vacancy_id' => $this->convocatory_modality_vacancy_id,
            'headquarter_name' => $this->convocatory_modality_vacancy->headquarter->name,
            'career_name' => $this->convocatory_modality_vacancy->career->name,
            'modality_name' => $this->convocatory_modality->modality->name,
            'payment_type_name' => $this->payment_type->name,
            'convocatory_modality_place_name' => $this->convocatory_modality_place->place->name,
            'studied_university_value' => $this->studied_university_value,
            'deposits' => $deposits,
            'deposits_total' => $deposits_total
        ];
    }
}
