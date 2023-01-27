<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class CollectionRequest extends FormRequest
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
            'pe_index' => 'required',
            'account_id' => 'required',
            'file' =>  'required|mimes:txt',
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
            'pe_index.required' => 'La :attribute es obligatoria',
            'account_id.required' => 'El :attribute es obligatorio',
            'file.required' => 'El :attribute es obligatorio',
            'file.mimes' => 'El :attribute debe tener extensión .txt'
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
            'pe_index' => 'entidad de pago',
            'account_id' => 'número de cuenta',
            'file' => 'archivo del recaudo'
        ];
    }
}
