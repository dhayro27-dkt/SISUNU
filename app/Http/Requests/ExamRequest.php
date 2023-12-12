<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExamRequest extends FormRequest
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
            'description' => 'required|max:50',
            'exam_place_id' => 'required',
            'exact_location' => 'required',
            'exam_date' => 'required',
            'exam_start_time' => 'required',
            'exam_end_time' => 'required',
            'entry_start_time' => 'required',
            'entry_end_time' => 'required',
            'correct_score' => 'required',
            'incorrect_score' => 'required',
            'blank_score' => 'required',
            'total_questions' => 'required',
            'academic_aptitude' => 'required',
            'type' => $this->method() === 'PUT' ? '' : 'required',
            'cm_places' => $this->method() === 'PUT' ? '' : 'required',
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
            'description.required' => 'La :attribute es obligatorio',
            'description.max' => 'La :attribute debe contener máximo 50 caracteres',
            'exam_place_id.required' => 'El :attribute es obligatorio',
            'exact_location.required' => 'La :attribute es obligatorio',
            'exam_date.required' => 'La :attribute es obligatorio',
            'exam_start_time.required' => 'La :attribute es obligatorio',
            'exam_end_time.required' => 'La :attribute es obligatorio',
            'entry_start_time.required' => 'La :attribute es obligatorio',
            'entry_end_time.required' => 'La :attribute es obligatorio',
            'correct_score.required' => 'La :attribute es obligatorio',
            'incorrect_score.required' => 'La :attribute es obligatorio',
            'blank_score.required' => 'La :attribute es obligatorio',
            'total_questions.required' => 'El :attribute es obligatorio',
            'academic_aptitude.required' => 'El :attribute es obligatorio',
            'cm_places.required' => 'Seleccione al menos una variable para este examen'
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
            'code' => 'código modular',
            'name' => 'nombre del colegio',
            'level' => 'nivel',
            'latitude' => 'latitud',
            'longitude' => 'longitud',
            'school_type' => 'tipo de colegio',
            'department' => 'departamento',
            'province' => 'provincia',
            'district' => 'distrito',
        ];
    }
}
