<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OpticSheetRequest extends FormRequest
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
            'type' => 'required',
            'exam_id' => 'required',
            'file' => 'required',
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
            'type.required' => 'El :attribute es obligatorio',
            'exam_id.required' => 'La :attribute es obligatorio',
            'file.required' => 'El :attribute es obligatorio',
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
            'type' => 'tipo de ficha optica',
            'exam_id' => 'id del examen',
            'file' => 'archivo'
        ];
    }
}
