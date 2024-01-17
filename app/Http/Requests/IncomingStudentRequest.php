<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IncomingStudentRequest extends FormRequest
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
            'state_regulation' => $this->before_state_regulation != 3 && $this->before_state_regulation != 4 ? 'required' : '',
            'reason' => 'required',
            'file' => 'required|mimes:pdf|max:2000',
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
            'state_regulation.required' => 'El :attribute es obligatorio',
            'reason.required' => 'El :attribute es obligatorio',
            'file.required' => 'El :attribute es obligatorio',
            'file.mimes' => 'El :attribute debe tener extensión .pdf',
            'file.max' => 'El :attribute debe pesar máximo 2MB',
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
            'state_regulation' => 'estado',
            'reason' => 'razón',
            'file' => 'documento',
        ];
    }
}
