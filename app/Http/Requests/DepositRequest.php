<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DepositRequest extends FormRequest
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
        $rule = Rule::unique('deposits')->where(function ($query) {
            return $query->where('movement_number', $this->movement_number)
                        ->where('payment_date', $this->payment_date);
        });

        if ($this->method() === 'PUT') $rule = Rule::unique('deposits')->where(function ($query) {
            return $query->where('movement_number', $this->movement_number)
                        ->where('payment_date', $this->payment_date);
        })->ignore($this->id);

        return [
            'document_type_id' => 'required',
            'document_number' => 'required',
            'payment_concept_id' => 'required',
            'payment_entity_id' => 'required',
            'account_id' => 'required',
            'movement_number' => ['required', $rule, 'numeric'],
            'payment_date' => 'required|date',
            'amount_deposited' => 'required|numeric',
            'observation' => $this->both_inscription ? 'required' : '',
            'state' => 'required',
            'collection_detail_id' => '',
        ];
    }

    public function messages()
    {
        return [
            'document_type_id.required' => 'El :attribute es obligatorio',
            'document_number.required' => 'El :attribute es obligatorio.',
            'payment_concept_id.required' => 'El :attribute es obligatorio.',
            'payment_entity_id.required' => 'El :attribute es obligatorio.',
            'account_id.required' => 'El :attribute es obligatorio.',
            'movement_number.required' => 'El :attribute es obligatorio.',
            'movement_number.numeric' => 'El :attribute debe ser un número.',
            'movement_number.unique' => 'El :attribute ya fue registrado.',
            'payment_date.required' => 'La :attribute es obligatorio.',
            'payment_date.date' => 'Ingrese una fecha válida.',
            'amount_deposited.required' => 'El :attribute es obligatorio.',
            'amount_deposited.numeric' => 'El :attribute debe ser un número.',
            'state.required' => 'El :attribute es obligatorio.',
            'observation.required' => 'La :attribute es obligatoria.',
        ];
    }

    public function attributes()
    {
        return [
            'document_type_id' => 'tipo de documento',
            'document_number' => 'número de documento',
            'payment_concept_id' => 'concepto de pago',
            'payment_entity_id' => 'entidad de pago',
            'account_id' => 'número de cuenta',
            'movement_number' => 'número de movimiento',
            'payment_date' => 'fecha de pago',
            'amount_deposited' => 'monto depositado',
            'state' => 'estado',
            'observation' => 'observación',
        ];
    }
}
