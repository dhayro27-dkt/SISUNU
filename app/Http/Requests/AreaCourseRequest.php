<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AreaCourseRequest extends FormRequest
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
        // dd($this);

        $rule = Rule::unique('area_course')->where(function ($query) {
            return $query->where('area_id', $this->area_id);
        });

        if ($this->method() === 'PUT') $rule = Rule::unique('area_course')->where(function ($query) {
            return $query->where('area_id', $this->area_id);
        })->ignore($this->course_id, 'course_id');

        return [
            'range_questions' => 'required',
            'course_id' => ['required', $rule],
            'area_id' => 'required',
            'state' => ($this->method() === 'PUT' ?  'required' : ''),
        ];
    }

    public function messages()
    {
        return [
            'range_questions.required' => 'El :attribute es obligatorio',
            'area_id.required' => 'El :attribute es obligatorio',
            'course_id.required' => 'El :attribute es obligatorio',
            'course_id.unique' => 'Este :attribute ya existe',
            'state.required' => 'El :attribute es obligatorio.',
        ];
    }

    public function attributes()
    {
        return [
            'range_questions' => 'rango de preguntas',
            'area_id' => 'area',
            'course_id' => 'curso',
            'state' => 'estado'
        ];
    }
}
