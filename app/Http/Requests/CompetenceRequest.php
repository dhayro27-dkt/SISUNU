<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CompetenceRequest extends FormRequest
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
        $rule = Rule::unique('competences')->where(function ($query) {
            return $query->where('competence_model_id', $this->competence_model_id);
        });

        if ($this->method() === 'PUT') $rule = Rule::unique('competences')->where(function ($query) {
            return $query->where('competence_model_id', $this->competence_model_id);
        })->ignore($this->id);

        return [
            'name' => ['required', $rule],
            'denomination' => ['required'],
            'competence_model_id' => ['required'],
            'courses' => $this->method() === 'PUT' ? '' : 'required',
            'state' => $this->method() === 'PUT' ?  'required' : '',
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
            'denomination.required' => 'La :attribute es obigatorio',
            'courses.required' => 'Los :attribute es obigatorio',
            'competence_model_id.required' => 'El :attribute es obligatorio',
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
            'name' => 'nombre de la competencia',
            'denomination' => 'denominación',
            'courses' => 'cursos',
            'competence_model_id' => 'modelo de la competencia',
            'state' => 'estado'
        ];
    }
}
