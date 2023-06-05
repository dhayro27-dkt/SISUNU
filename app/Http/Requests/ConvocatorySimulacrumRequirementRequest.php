<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConvocatorySimulacrumRequirementRequest extends FormRequest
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
            'requirement_id' => 'required',
            'simulacrum_id' => ($this->method() === 'PUT' ?  'required' : ''),
            'required_registration' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'requirement_id.required' => 'El :attribute es obligatorio',
            'simulacrum_id.required' => 'El :attribute es obligatorio',
            'required_registration.required' => 'El :attribute es obligatorio',
        ];
    }

    public function attributes()
    {
        return [
            'requirement_id' => 'requisito',
            'simulacrum_id' => 'código de simulacro',
            'required_registration' => 'modo de inscripción',
        ];
    }
}
