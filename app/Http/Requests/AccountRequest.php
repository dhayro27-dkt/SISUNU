<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AccountRequest extends FormRequest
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
        $rule = Rule::unique('accounts')->where(function ($query) {
            return $query->where('payment_entity_id', $this->payment_entity_id);
        });

        if ($this->method() === 'PUT') $rule = Rule::unique('accounts')->where(function ($query) {
            return $query->where('payment_entity_id', $this->payment_entity_id);
        })->ignore($this->id);

        return [
            'value' => ['required', $rule],
            'type_file' => ['required'],
            'order' => $this->method() === 'PUT' ?  'required' : '',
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
            'value.required' => 'El :attribute es obligatoria',
            'value.unique' => 'El :attribute debe ser única',
            'type_file.required' => 'El :attribute es obligatorio',
            'order.required' => 'El :attribute es obligatorio',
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
            'value' => 'número de cuenta',
            'type_file' => 'tipo de archivo',
            'order' => 'número de orden',
            'state' => 'estado'
        ];
    }
}
