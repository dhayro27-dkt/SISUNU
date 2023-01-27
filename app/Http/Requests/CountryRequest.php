<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CountryRequest extends FormRequest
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
            'code' => 'required|unique:countries,code' . ($this->method() === 'PUT' ?  ',' . $this->country->id : ''),
            'name' => 'required|unique:countries,name' . ($this->method() === 'PUT' ?  ',' . $this->country->id : '')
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
            'code.unique' => 'Este código ya existe',
            'name.required' => 'El :attribute es obligatorio',
            'name.unique' => 'Este país ya existe'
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
            'code' => 'código',
            'name' => 'nombre de un país'
        ];
    }
}
