<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EntranceCertificateRequest extends FormRequest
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
            'name' => 'required',
            'content' => 'required',
            'color_signature' => 'required',
            'position_init' => 'required',
            'position_signature' => 'required',
            'state' => 'required',
            'stamp_image' => $this->save_file_signature == 'true' ? 'required|max:2048' : '',
            'background_image' => $this->save_file_background == 'true' ? 'required|max:2048' : '',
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
            'position_init.required' => 'La :attribute es obligatoria',
            'content.required' => 'El :attribute es obligatorio',
            'color_signature.required' => 'El :attribute es obligatorio',
            'position_signature.required' => 'La :attribute es obligatoria',
            'stamp_image.required' => 'La :attribute es obligatorio',
            'stamp_image.max' => 'La :attribute debe ser máximo 2MB',
            'background_image.required' => 'La :attribute es obligatorio',
            'background_image.max' => 'La :attribute debe ser máximo 2MB',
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
            'name' => 'nombre del modelo',
            'position_init' => 'posición inicial',
            'content' => 'contenido',
            'state' => 'estado',
            'color_signature' => 'color en la firma',
            'stamp_image' => 'imagen de sello',
            'background_image' => 'imagen de fondo',
            'position_signature' => 'posición de la firma',
        ];
    }
}
