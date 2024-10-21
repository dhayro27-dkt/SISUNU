<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ParticipantEnrollmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $participant = $this->participant;
        $person = $participant->person;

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
            'cellphone' => $participant->cellphone,
            'phone' => $participant->phone,
            'email' => $participant->email,
            'gender' => $participant->gender == 'M' ? 'MASCULINO' : 'FEMENINO',
            'ubigeo_address' => $participant->ubigeo_address->department . " / " . $participant->ubigeo_address->province . " / " . $participant->ubigeo_address->district,
            'address' => $participant->address,
            'birthdate' => $birthdate,
            'civil_status' => $person->civil_status,
            'married_name' => $person->married_name,
            'country_birth' => $person->country_birth->name,
            'nationality' => $person->nationality->name,
            'ubigeo_birth_id' => $person->ubigeo_birth_id,
            'ubigeo_birth_code' => $person->country_birth_id == 1 ? $person->ubigeo_birth->code : null,
            'ubigeo_birth' => $person->ubigeo_birth->department . " / " . $person->ubigeo_birth->province . " / " . $person->ubigeo_birth->district,
            'disabling_condition' => $participant->disabling_condition,
            'disability_id' => $participant->disability_id,
            'disability' => $participant->disability_id ? $participant->disability->description : 'NINGUNO',
            'country_school_id' => $participant->country_school_id,
            'school_id' => $participant->school_id,
            'school_type_id' => $participant->school_type_id,
            'school_type_name' => $participant->school_type_id ? $participant->school_type->name : $participant->school->schoolType->name,
            'school_code' => $participant->school_id ? $participant->school->code : null,
            'school_name' => $participant->school_id ? $participant->school->name : $participant->school_name,
            'ubigeo_school' => $participant->school_id ? $participant->country_school->name . ' / ' . $participant->school->ubigeo->department . " / " . $participant->school->ubigeo->province . " / " . $participant->school->ubigeo->district : $participant->school_name,
            'graduation_year' => $participant->graduation_year,
            'mother_tongue' => $person->mother_tongue,
            'ethnic_identity' => $person->ethnic_identity ? $person->ethnic_identity : '',
            'native_language_id' => $person->native_language_id ? $person->native_language_id : '',
            'foreign_language_id' => $person->foreign_language_id ? $person->foreign_language_id : '',
            'photo_src' => $person->photo_src ? '/opening/photos/' . $person->id . '/show' : ($person->gender == 'M' ? '/img/man.png' : '/img/women.png'),
            'photo_file' => '',
            'exam_code' => $this->exam_code,
            'simulacrum_place_id' => $this->simulacrum_place_id,
            'simulacrum_place_name' => $this->simulacrum_place->exam_place->name,
            'career_id' => $this->career_id,
            'career_name' => $this->career->name,
            'deposits' => $deposits,
            'deposits_total' => $deposits_total
        ];
    }
}
