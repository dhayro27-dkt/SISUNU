<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AlternativeRequest extends FormRequest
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
        $rule = Rule::unique('alternatives')->where(function ($query) {
            return $query->where('question_id', $this->question_id);
        });

        if ($this->method() === 'PUT') $rule = Rule::unique('alternatives')->where(function ($query) {
            return $query->where('question_id', $this->question_id);
        })->ignore($this->id);

        return [
            'choice' => ['required', $rule],
            'mode' => ['required'],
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
            'choice.required' => 'La :attribute es obligatoria',
            'choice.unique' => 'La :attribute debe ser única',
            'mode.required' => 'Selecciona al menos una :attribute',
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
            'choice' => 'alternativa',
            'mode' => 'opcion',
            'state' => 'estado'
        ];
    }
}
