<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SanctionedPersonRequest extends FormRequest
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
            'document_type_id' => 'required',
            'document_number' => 'required',
            'fullname' => 'required',
            'start_date' => 'required',
            'end_date' => $this->bool_end_date == 'true' ? 'required' : '',
            'description' => 'required',
            'state' => 'required',
            'file' => '',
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
            'start_date.required' => 'La :attribute es obligatorio',
            'end_date.required' => 'La :attribute es obligatorio',
            'description.required' => 'El :attribute es obligatorio',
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
            'document_type_id' => 'tipo de documento',
            'document_number' => 'número de documento',
            'fullname' => 'apellido y nombre',
            'start_date' => 'fecha de inicio',
            'end_date' => 'fecha de finalización',
            'description' => 'motivo de la inhabilitación',
            'state' => 'estado',
        ];
    }
}
