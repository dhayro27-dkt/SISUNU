<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConvocatorySimulacrumPlaceRequest extends FormRequest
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
            'start_date' => 'required|date|before_or_equal:end_date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'required|date_format:H:i:s',
            'end_time' => 'required|date_format:H:i:s',
            'inscription_type' => 'required',
            'days' => 'required',
            'simulacrum_id' => ($this->method() === 'PUT' ? '' : 'required'),
            'places' => ($this->method() === 'PUT' ? '' : 'required'),
            'exam_place_id' => 'required',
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
            'start_date.required' => 'La :attribute es obligatorio',
            'start_date.date' => 'La :attribute debe estar en formato fecha',
            'start_date.before_or_equal' => 'La :attribute debe ser una fecha anterior o igual a la fecha de finalización',
            'end_date.required' => 'La :attribute es obligatorio',
            'end_date.date' => 'La :attribute debe estar en formato fecha',
            'end_date.after_or_equal' => 'La :attribute debe ser una fecha posterior o igual a la fecha de inicio',
            'start_time.required' => 'La :attribute es obligatorio',
            'start_time.date_format' => 'La :attribute debe estar en formato hora',
            'end_time.required' => 'La :attribute es obligatorio',
            'end_time.date_format' => 'La :attribute debe estar en formato hora',
            'inscription_type.required' => 'El :attribute es obligatorio',
            'days.required' => 'Los :attribute son obligatorios',
            'simulacrum_id.required' => 'El :attribute es obligatorio',
            'places.required' => 'El :attribute es obligatorio',
            'exam_place_id.required' => 'El :attribute es obligatorio',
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
            'start_date' => 'fecha de inicio',
            'end_date' => 'fecha de finalización',
            'start_time' => 'hora de inicio',
            'end_time' => 'hora de finalización',
            'inscription_type' => 'tipo de inscripción',
            'days' => 'días disponibles para la inscripción',
            'simulacrum_id' => 'código de simulacro',
            'places' => 'lugar de inscripcion',
            'exam_place_id' => 'lugar de examen',
        ];
    }
}
