<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PersonRequest extends FormRequest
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
            'first_surname' => 'required',
            'name' => 'required',
            'civil_status' => 'required',
            'married_name' => 'nullable',
            'gender' => 'required',
            'nationality_id' => 'required',
            'country_birth_id' => 'required|exists:countries,id',
            'ubigeo_code' => 'required_if:country_birth_id,1',
            'birthdate' => 'required',
            'mother_tongue' => 'required',
            'disabling_condition' => 'required',
            'disability_id' => 'required_if:disabling_condition,1',
            'cellphone' => 'required',
            'email' => 'required',
            'ubigeo_address_id' => 'required',
            'address' => 'required',
            'graduation_year' => 'required',
            'country_school_id' => 'required',
            'school_code' => 'required_if:country_school_id,1',
            'school_name' => 'required_unless:country_school_id,1',
            'school_type_id' => 'required',
            'post_unu' => 'required|numeric',
            'post_others' => 'required|numeric',
        ];
    }

    public function withValidator($validator)
    {
        $validator->sometimes('married_name', 'required', function ($input) {
            return $input->civil_status === 'CASADO(A)' && $input->gender === 'F';
        });
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'first_surname.required' => 'Ingrese primer apellido',
            'name.required' => 'Ingrese nombres',
            'civil_status.required' => 'Seleccione una opción',
            'married_name.required' => 'Ingrese apellido de Casada',
            'gender.required' => 'Seleccione un sexo',
            'nationality_id.required' => 'Seleccione una nacionalidad',
            'country_birth_id.required' => 'Seleccione un país',
            'country_birth_id.exists' => 'El país no existe',
            'ubigeo_code.required_if' => 'Ingrese un código de ubigeo',
            'birthdate.required' => 'Ingrese fecha de nacimiento',
            'mother_tongue.required' => 'Ingrese lengua materna',
            'disabling_condition.required' => 'Seleccione una opción',
            'disability_id.required_if' => 'Seleccione una opción',
            'cellphone.required' => 'Ingrese su n+umero de celular',
            'email.required' => 'Ingrese un correo válido',
            'ubigeo_address_id.required' => 'Seleccione su dirección',
            'address.required' => 'Ingrese su dirección',
            'graduation_year.required' => 'Ingrese año de graduación',
            'country_school_id.required' => 'Ingrese país del colegio',
            'school_code.required_if' => 'Ingrese codigo modular',
            'school_name.required_unless' => 'Ingrese nombre de su colegio',
            'school_type_id.required' => 'Seleccione tipo de colegio',
            'post_unu.required' => 'Ingrese un número',
            'post_unu.numeric' => 'Ingrese un número',
            'post_others.required' => 'Ingrese un número',
            'post_others.numeric' => 'Ingrese un número',
        ];
    }

}
