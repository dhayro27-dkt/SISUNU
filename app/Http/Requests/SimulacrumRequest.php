<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SimulacrumRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'description' => 'required',
            'exam_date' => 'required|date',
            'beneficiaries' => 'required',
            'amount' => 'required',
            'convocatory_id' => 'required',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'description.required' => 'La :attribute es obligatorio',
            'exam_date.required' => 'La :attribute es obligatorio',
            'exam_date.date' => 'La :attribute es obligatorio',
            'beneficiaries.required' => 'El :attribute es obligatorio',
            'amount.required' => 'El :attribute es obligatorio',
            'convocatory_id.required' => 'La :attribute es obligatorio',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'description' => 'descripción',
            'exam_date' => 'fecha del examen',
            'beneficiaries' => 'número de beneficiarios',
            'amount' => 'monto requerido',
            'convocatory_id' => 'convocatoria',
        ];
    }
}
