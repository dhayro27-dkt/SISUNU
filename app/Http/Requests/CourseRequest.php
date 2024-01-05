<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CourseRequest extends FormRequest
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
        $rule = Rule::unique('courses')->where(function ($query) {
            return $query->where('curricular_area_id', $this->curricular_area_id);
        });

        if ($this->method() === 'PUT') $rule = Rule::unique('courses')->where(function ($query) {
            return $query->where('curricular_area_id', $this->curricular_area_id);
        })->ignore($this->id);

        return [
            'name' => ['required', $rule],
            'abbreviation' => ['required'],
            'curricular_area_id' => ['required'],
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
            'abbreviation.required' => 'La :attribute es obigatorio',
            'curricular_area_id.required' => 'El :attribute es obligatorio',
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
            'name' => 'curso',
            'abbreviation' => 'abreviación',
            'curricular_area_id' => 'opcion',
            'state' => 'estado'
        ];
    }
}
