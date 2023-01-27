<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ModalityRequirementRequest extends FormRequest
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

        $rule = Rule::unique('modality_requirement')->where(function ($query) {
            return $query->where('modality_id', $this->modality_id);
        });

        if ($this->method() === 'PUT') $rule = Rule::unique('modality_requirement')->where(function ($query) {
            return $query->where('modality_id', $this->modality_id);
        })->ignore($this->requirement_id, 'requirement_id');

        return [
            'requirement_id' => ['required', $rule],
            'order' => ($this->method() === 'PUT' ?  'required' : ''),
            'state' => ($this->method() === 'PUT' ?  'required' : ''),
        ];
    }

    public function messages()
    {
        return [
            'requirement_id.required' => 'El :attribute es obligatorio',
            'requirement_id.unique' => 'Este :attribute ya existe',
            'order.required' => 'El :attribute es obligatorio.',
            'state.required' => 'El :attribute es obligatorio.',
        ];
    }

    public function attributes()
    {
        return [
            'requirement_id' => 'requisito',
            'order' => 'número de orden',
            'state' => 'estado'
        ];
    }
}
