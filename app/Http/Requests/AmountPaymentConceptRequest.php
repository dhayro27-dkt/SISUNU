<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AmountPaymentConceptRequest extends FormRequest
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
            'order' => $this->method() === 'PUT' ?  'required' : '',
            'description' => '',
            'amount' => 'required',
            'payment_concept_id' => 'required',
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
            'order.required' => 'El :attribute es obligatorio',
            'description.required' => 'La :attribute es obligatorio',
            'amount.required' => 'El :attribute es obligatorio',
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
            'order' => 'número de orden',
            'description' => 'descripción',
            'amount' => 'monto',
        ];
    }
}
