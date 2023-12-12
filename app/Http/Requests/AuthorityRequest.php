<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AuthorityRequest extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        return [
            'dni' => 'required',
            'fullname' => 'required',
            'cellphone' => 'required',
            'charge' => $this->method() === 'PUT' ? '' : 'required',
            'job_description' => 'required',
            'number_resolution' => ($this->method() === 'PUT' ? ($this->change_file == 'true' ? 'required' : '') : 'required'),
            'resolution' => ($this->method() === 'PUT' ? ($this->change_file == 'true' ? 'required|mimes:pdf|max:2040' : '') : 'required|mimes:pdf|max:2040'),
            'state' => 'required',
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
            'dni.required' => 'El :attribute es obligatorio.',
            'fullname.required' => 'El :attribute es obligatorio',
            'cellphone.required' => 'El :attribute es obligatorio',
            'charge.required' => 'El :attribute es obligatorio',
            'job_description.required' => 'La :attribute es obligatorio',
            'number_resolution.required' => 'El :attribute es obligatorio',
            'resolution.required' => 'El :attribute es obligatorio',
            'resolution.mimes' => 'El :attribute debe tener extensión .pdf',
            'resolution.max' => 'El :attribute debe pesar máximo 2MB',
            'state.required' => 'El :attribute es obligatorio',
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
            'dni' => 'dni',
            'fullname' => 'nombre completo',
            'cellphone' => 'número de celular',
            'charge' => 'cargo',
            'job_description' => 'descripción',
            'number_resolution' => 'número de resolución',
            'resolution' => 'archivo',
            'state' => 'estado',
        ];
    }
}
