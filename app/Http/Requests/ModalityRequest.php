<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ModalityRequest extends FormRequest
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
            'code' => 'required|unique:modalities,code' . ($this->method() === 'PUT' ?  ',' . $this->modality->id : ''),
            'name' => 'required',
            'abbreviature' => 'required',
            'type' => 'required',
            'is_reserve' => 'required',
            'automatic_registration' => 'required',
            'description' => 'required',
            'university_origin' => 'required',
            'state' =>  'required',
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
            'code.unique' => 'El :attribute ya existe',
            'name.required' => 'El :attribute es obligatorio',
            'abbreviature.required' => 'La :attribute es obligatorio',
            'type.required' => 'La :attribute es obligatoria',
            'is_reserve.required' => ':attribute es obligatoria',
            'automatic_registration.required' => 'Seleccione una opción',
            'description.required' => 'La :attribute es obligatoria',
            'university_origin.required' => 'Los :attribute son obligatorios',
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
            'code' => 'código',
            'name' => 'nombre de modalidad de admisión',
            'abbreviature' => 'abreviatura',
            'type' => 'tipo de modalidad',
            'is_reserve' => 'Es reserva',
            'description' => 'descripción',
            'university_origin' => 'datos de universidad',
            'state' => 'estado',
        ];
    }
}
