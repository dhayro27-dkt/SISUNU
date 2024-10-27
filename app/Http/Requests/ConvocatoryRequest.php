<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConvocatoryRequest extends FormRequest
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
            'name' => 'required',
            'factor_item' => 'required',
            'automatic_item' => 'required',
            'start_date' => 'required|date|before_or_equal:end_date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'name_resolution_vacants' => ($this->method() === 'PUT' ? ($this->change_file_vacant == 'true' ? 'required' : '') : 'required'),
            'name_resolution_cronogram' => ($this->method() === 'PUT' ? ($this->change_file_cronogram == 'true' ? 'required' : '') : 'required'),
            'name_resolution_prospect' => ($this->method() === 'PUT' ? ($this->change_file_prospect == 'true' ? 'required' : '') : 'required'),
            'file_vacant' =>  ($this->method() === 'PUT' ? ($this->change_file_vacant == 'true' ? 'required|mimes:pdf|max:2000' : '') : 'required|mimes:pdf|max:2000'),
            'file_cronogram' =>  ($this->method() === 'PUT' ? ($this->change_file_cronogram == 'true' ? 'required|mimes:pdf|max:2000' : '') : 'required|mimes:pdf|max:2000'),
            'file_prospect' =>  ($this->method() === 'PUT' ? ($this->change_file_prospect == 'true' ? 'required|mimes:pdf|max:25000' : '') : 'required|mimes:pdf|max:25000'),
            'process_id' => 'required',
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
            'factor_item.required' => 'El :attribute es obligatorio',
            'automatic_item' => 'El número de artículo es obligatorio',
            'process_id' => 'El :attribute es obligatorio',
            'start_date.required' => 'La :attribute es obligatorio',
            'start_date.date' => 'La :attribute debe estar en formato fecha',
            'start_date.before_or_equal' => 'La :attribute debe ser una fecha anterior o igual a la fecha de finalización',
            'end_date.required' => 'La :attribute es obligatorio',
            'end_date.date' => 'La :attribute debe estar en formato fecha',
            'end_date.after_or_equal' => 'La :attribute debe ser una fecha posterior o igual a la fecha de inicio',
            'name_resolution_vacants.required' => 'El :attribute es obligatorio',
            'file_vacant.required' => 'El :attribute es obligatorio',
            'file_vacant.mimes' => 'El :attribute debe tener extensión .pdf',
            'file_vacant.max' => 'El :attribute debe pesar máximo 2MB',
            'name_resolution_cronogram.required' => 'El :attribute es obligatorio',
            'file_cronogram.required' => 'El :attribute es obligatorio',
            'file_cronogram.mimes' => 'El :attribute debe tener extensión .pdf',
            'file_cronogram.max' => 'El :attribute debe pesar máximo 2MB',
            'name_resolution_prospect.required' => 'El :attribute es obligatorio',
            'file_prospect.required' => 'El :attribute es obligatorio',
            'file_prospect.mimes' => 'El :attribute debe tener extensión .pdf',
            'file_prospect.max' => 'El :attribute debe pesar máximo 2MB',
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
            'name' => 'nombre de la convocatoria',
            'factor_item' => 'artículo del factor',
            'process_id' => 'proceso',
            'start_date' => 'fecha de inicio',
            'end_date' => 'fecha de finalización',
            'name_resolution_vacants' => 'número de resolución de las vacantes',
            'file_vacant' => 'archivo',
            'name_resolution_cronogram' => 'número de resolución del cronograma',
            'file_cronogram' => 'archivo',
            'name_resolution_prospect' => 'número de resolución del prospecto',
            'file_prospect' => 'archivo',
        ];
    }
}
