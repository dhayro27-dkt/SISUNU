<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConvocatoryModalityRequest extends FormRequest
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
            'exam_date' => 'required|date',
            'goal' => 'required',
            'admission_type' => 'required',
            'start_date_documents' => 'required|date|before_or_equal:end_date_documents',
            'end_date_documents' => 'required|date|after_or_equal:start_date_documents',
            'start_date_constancies' => 'required|date|before_or_equal:end_date_constancies',
            'end_date_constancies' => 'required|date|after_or_equal:start_date_constancies',
            'modality_id' => 'required',
            'min_year_graduation' => 'required',
            'max_year_graduation' => 'required',
            'evaluation_formula_id' => 'required',
            'convocatory_id' => 'required',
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
            'exam_date.required' => 'La :attribute es obligatorio',
            'goal.required' => 'La :attribute es obligatorio',
            'admission_type.required' => 'El :attribute es obligatorio',
            'exam_date.date' => 'La :attribute es obligatorio',
            'start_date_documents.required' => 'La :attribute es obligatorio',
            'start_date_documents.date' => 'La :attribute debe estar en formato fecha',
            'start_date_documents.before_or_equal' => 'La :attribute debe ser una fecha anterior o igual a la fecha de finalización',
            'end_date_documents.required' => 'La :attribute es obligatorio',
            'end_date_documents.date' => 'La :attribute debe estar en formato fecha',
            'end_date_documents.after_or_equal' => 'La :attribute debe ser una fecha posterior o igual a la fecha de inicio',
            'start_date_constancies.required' => 'La :attribute es obligatorio',
            'start_date_constancies.date' => 'La :attribute debe estar en formato fecha',
            'start_date_constancies.before_or_equal' => 'La :attribute debe ser una fecha anterior o igual a la fecha de finalización',
            'end_date_constancies.required' => 'La :attribute es obligatorio',
            'end_date_constancies.date' => 'La :attribute debe estar en formato fecha',
            'end_date_constancies.after_or_equal' => 'La :attribute debe ser una fecha posterior o igual a la fecha de inicio',
            'modality_id.required' => 'La :attribute es obligatorio',
            'min_year_graduation.required' => 'El :attribute es obligatorio',
            'max_year_graduation.required' => 'El :attribute es obligatorio',
            'evaluation_formula_id.required' => 'La :attribute es obligatorio',
            'convocatory_id.required' => 'La :attribute es obligatorio',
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
            'exam_date' => 'fecha del examen',
            'goal' => 'meta de postulantes',
            'admission_type' => 'tipo de evaluación',
            'start_date_documents' => 'fecha de inicio',
            'end_date_documents' => 'fecha de finalización',
            'start_date_constancies' => 'fecha de inicio',
            'end_date_constancies' => 'fecha de finalización',
            'convocatory_id' => 'convocatoria',
            'modality_id' => 'modalidad',
            'min_year_graduation' => 'minimo año de egreso',
            'max_year_graduation' => 'máximo año de egreso',
            'evaluation_formula_id' => 'formula de evalaución',
        ];
    }
}
