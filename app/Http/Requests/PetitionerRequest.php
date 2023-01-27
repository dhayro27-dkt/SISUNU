<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PetitionerRequest extends FormRequest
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
            'document_type_id' => 'required',
            'document_number' => 'required',
            'fullname' => 'required',
            'description' => 'required',
            'payment_type_id' => 'required',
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
            'document_type_id.required' => 'El :attribute es obligatorio',
            'document_number.required' => 'El :attribute es obligatorio',
            'fullname.required' => 'El :attribute es obligatorio',
            'description.required' => 'El :attribute es obligatorio',
            'payment_type_id.required' => 'El :attribute es obligatorio',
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
            'document_type_id' => 'tipo de documento',
            'document_number' => 'número de documento',
            'fullname' => 'nombre completo',
            'description' => 'motivo',
            'payment_type_id' => 'tipo de pago',
        ];
    }
}
