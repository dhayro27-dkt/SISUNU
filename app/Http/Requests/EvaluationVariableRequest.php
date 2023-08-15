<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EvaluationVariableRequest extends FormRequest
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
            'variable' => 'required',
            'examen' => 'required',
            'convocatory_modality_id' => $this->convocatory_modality_id ? 'required' : (!$this->simulacrum_id ? 'required' : ''),
            'simulacrum_id' => $this->simulacrum_id ? 'required' : (!$this->convocatory_modality_id ? 'required' : ''),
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
            'variable.required' => 'La :attribute es obligatorio',
            'convocatory_modality_id.required' => 'La :attribute es obligatorio',
            'simulacrum_id.required' => 'El :attribute es obligatorio',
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
            'variable' => 'variable',
            'convocatory_modality_id' => 'modalidad',
            'simulacrum_id' => 'simulacro de admisión',
        ];
    }
}
