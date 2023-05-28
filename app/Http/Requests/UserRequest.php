<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
            'dni' => 'required',
            'fullname' => 'required',
            'cellphone' => 'required',
            'email' => 'required|email',
            'role' => 'required',
            'username' => 'required',
            'password' => ($this->method() === 'PUT' ? ($this->change_password == true ? 'required' : '') : 'required'),
            'state' => 'required'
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
            'dni.required' => 'El :attribute es obligatorio',
            'fullname.required' => 'El :attribute es obligatorio',
            'cellphone.required' => 'El :attribute es obligatorio',
            'email.required' => 'El :attribute es obligatorio',
            'email.email' => 'Ingrese un :attribute válido',
            'role.required' => 'Selecciona un :attribute',
            'username.required' => 'El :attribute es obligatorio',
            'password.required' => 'La :attribute es obligatorio',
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
            'cellphone' => 'celular',
            'email' => 'correo electrónico',
            'role' => 'rol',
            'username' => 'usuario',
            'password' => 'contraseña',
            'state' => 'estado',
        ];
    }
}
