<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ModalityPaymentTypeRequest extends FormRequest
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

        $rule = Rule::unique('modality_payment_type')->where(function ($query) {
            return $query->where('modality_id', $this->modality_id);
        });

        if ($this->method() === 'PUT') $rule = Rule::unique('modality_payment_type')->where(function ($query) {
            return $query->where('modality_id', $this->modality_id);
        })->ignore($this->payment_type_id, 'payment_type_id');

        return [
            'payment_type_id' => ['required', $rule],
            'order' => ($this->method() === 'PUT' ?  'required' : ''),
            'amount' => 'required|numeric',
            'amount_by_registered' => 'numeric',
            'state' => ($this->method() === 'PUT' ?  'required' : ''),
        ];
    }

    public function messages()
    {
        return [
            'payment_type_id.required' => 'El :attribute es obligatorio',
            'payment_type_id.unique' => 'Este :attribute ya existe',
            'order.required' => 'El :attribute es obligatorio.',
            'amount.required' => 'El :attribute es obligatorio.',
            'amount.numeric' => 'El :attribute debe ser un número.',
            'amount_by_registered.numeric' => 'El :attribute debe ser un número.',
            'state.required' => 'El :attribute es obligatorio.',
        ];
    }

    public function attributes()
    {
        return [
            'payment_type_id' => 'requisito',
            'order' => 'número de orden',
            'amount' => 'monto',
            'amount_by_registered' => 'monto para postulantes inscritos',
            'state' => 'estado'
        ];
    }
}
