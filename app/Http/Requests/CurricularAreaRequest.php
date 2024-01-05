<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CurricularAreaRequest extends FormRequest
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
            'name' => 'required|unique:curricular_areas,name' . ($this->method() === 'PUT' ?  ',' . $this->curricular_area->id : ''),
            'abbreviation' => 'required',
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
            'name.required' => 'El :attribute es obligatorio',
            'name.unique' => 'El :attribute ya existe',
            'abbreviation.required' => 'La :attribute es obligatorio',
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
            'name' => 'area curricular',
            'abbreviation' => 'abreviacion',
            'state' => 'estado',
        ];
    }
}
