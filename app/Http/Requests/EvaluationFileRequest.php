<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EvaluationFileRequest extends FormRequest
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
            'start_date' => 'required',
            'end_date' => 'required',
            'modalities' => $this->method() === 'PUT' ?  '' : 'required',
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
            'description.required' => 'La :attribute es obligatoria',
            'start_date.required' => 'La :attribute es obligatorio',
            'end_date.required' => 'La :attribute es obligatorio',
            'modalities.required' => 'Selecciona al menos una modalidad',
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
            'start_date' => 'fecha de inicio',
            'end_date' => 'fecha de finalización',
            'modalities' => 'modalidad'
        ];
    }
}
