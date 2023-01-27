<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UbigeoRequest extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        $rule = Rule::unique('ubigeos')->where(function ($query) {
            return $query->where('type', $this->type);
        });

        if ($this->method() === 'PUT') $rule = Rule::unique('ubigeos')->where(function ($query) {
            return $query->where('type', $this->type);
        })->ignore($this->id);

        return [
            'code' => ['required', 'numeric', $rule],
            'department' => 'required',
            'province' => 'required',
            'district' => 'required',
            'type' => 'required'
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
            'code.required' => 'El :attribute es obligatorio',
            'code.numeric' => 'El :attribute debe ser un número',
            'code.unique' => 'El :attribute ya existe',
            'department.required' => 'El :attribute es obligatorio',
            'province.required' => 'La :attribute es obligatorio',
            'district.required' => 'El :attribute es obligatorio',
            'type.required' => 'El :attribute es obligatorio'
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
            'code' => 'código',
            'department' => 'departamento',
            'province' => 'provincia',
            'district' => 'distrito',
            'type' => 'tipo'
        ];
    }
}
