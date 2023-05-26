<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SchoolRequest extends FormRequest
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
        $rule = Rule::unique('schools');;

        if ($this->method() === 'PUT') $rule = Rule::unique('schools')->ignore($this->id);

        return [
            'code' => ['required', 'numeric', $rule],
            'name' => 'required',
            'level' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'school_type' => 'required',
            'department' => 'required',
            'province' => 'required',
            'district' => 'required',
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
            'code.required' => 'El :attribute es obligatorio',
            'code.numeric' => 'El :attribute debe ser un número',
            'code.unique' => 'El :attribute ya existe',
            'name.required' => 'El :attribute es obligatorio',
            'level.required' => 'El :attribute es obligatorio',
            'latitude.required' => 'La :attribute es obligatorio',
            'longitude.required' => 'La :attribute es obligatorio',
            'school_type.required' => 'El :attribute es obligatorio',
            'department.required' => 'El :attribute es obligatorio',
            'province.required' => 'La :attribute es obligatorio',
            'distric t.required' => 'El :attribute es obligatorio',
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
            'code' => 'código modular',
            'name' => 'nombre del colegio',
            'level' => 'nivel',
            'latitude' => 'latitud',
            'longitude' => 'longitud',
            'school_type' => 'tipo de colegio',
            'department' => 'departamento',
            'province' => 'provincia',
            'district' => 'distrito',
        ];
    }
}
