<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConvocatoryModalityPlaceRequest extends FormRequest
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
            'start_date_extemporaneous' => $this->exists_extemporaneous ? 'required|date|before_or_equal:end_date_extemporaneous' : '',
            'end_date_extemporaneous' => $this->exists_extemporaneous ? 'required|date|after_or_equal:start_date_extemporaneous': '',
            'amount_extemporaneous' => $this->exists_extemporaneous ? 'required|numeric' : '',
            'access_type' => 'required|max:1',
            'inscription_type' => $this->access_type == 1 ? 'required|min:1|max:3' : '',
            'places' => ($this->method() === 'PUT' ? '' : 'required'),
            'days' => 'required',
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
            'start_date_extemporaneous.required' => 'La :attribute es obligatorio',
            'start_date_extemporaneous.date' => 'La :attribute debe estar en formato fecha',
            'start_date_extemporaneous.before_or_equal' => 'La :attribute debe ser una fecha anterior o igual a la fecha de finalización',
            'end_date_extemporaneous.required' => 'La :attribute es obligatorio',
            'end_date_extemporaneous.date' => 'La :attribute debe estar en formato fecha',
            'end_date_extemporaneous.after_or_equal' => 'La :attribute debe ser una fecha posterior o igual a la fecha de inicio',
            'amount_extemporaneous.required' => 'El :attribute es obligatorio',
            'amount_extemporaneous.numeric' => 'El :attribute debe ser un número',
            'inscription_type.required' => 'El :attribute es obligatorio',
            'access_type.required' => 'El :attribute es obligatorio',
            'places.required' => 'El :attribute es obligatorio',
            'exam_place_id.required' => 'El :attribute es obligatorio',
            'days.required' => 'Los :attribute son obligatorios',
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
            'start_date_extemporaneous' => 'fecha de inicio',
            'end_date_extemporaneous' => 'fecha de finalización',
            'amount_extemporaneous' => 'monto adicional',
            'inscription_type' => 'tipo de inscripción',
            'access_type' => 'tipo de acceso',
            'places' => 'lugar de inscripción',
            'exam_place_id' => 'lugar de examen',
            'days' => 'días disponibles para la inscripción',
        ];
    }
}
