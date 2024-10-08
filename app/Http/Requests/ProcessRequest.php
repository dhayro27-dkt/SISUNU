<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProcessRequest extends FormRequest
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
            'name' => 'required|unique:processes,name' . ($this->method() === 'PUT' ?  ',' . $this->process->id : ''),
            'year_study' => 'required',
            'competence_model_id' => 'required',
            'start_date' => 'required|date|before_or_equal:end_date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'name_resolution_vacants' => ($this->method() === 'PUT' ? ($this->change_file == 'true' ? 'required' : '') : 'required'),
            'file' =>  ($this->method() === 'PUT' ? ($this->change_file == 'true' ? 'required|mimes:pdf|max:2000' : '') : 'required|mimes:pdf|max:2000'),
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
            'name.unique' => 'El :attribute debe ser único',
            'year_study.required' => 'El :attribute es obligatorio',
            'competence_model_id.required' => 'El :attribute es obligatorio',
            'start_date.required' => 'La :attribute es obligatorio',
            'start_date.date' => 'La :attribute debe estar en formato fecha',
            'start_date.before_or_equal' => 'La :attribute debe ser una fecha anterior o igual a la fecha de finalización',
            'end_date.required' => 'La :attribute es obligatorio',
            'end_date.date' => 'La :attribute debe estar en formato fecha',
            'end_date.after_or_equal' => 'La :attribute debe ser una fecha posterior o igual a la fecha de inicio',
            'name_resolution_vacants.required' => 'El :attribute es obligatorio',
            'file.required' => 'El :attribute es obligatorio',
            'file.mimes' => 'El :attribute debe tener extensión .pdf',
            'file.max' => 'El :attribute debe pesar máximo 2MB',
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
            'name' => 'nombre del proceso',
            'year_study' => 'año lectivo',
            'start_date' => 'fecha de inicio',
            'end_date' => 'fecha de finalización',
            'competence_model_id' => 'modelo de competencias',
            'name_resolution_vacants' => 'número de resolución',
            'file' => 'archivo'
        ];
    }
}
