<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CareerHeadquarterRequest extends FormRequest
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

        $rule = Rule::unique('career_headquarter')->where(function ($query) {
            return $query->where('headquarter_id', $this->headquarter_id);
        });

        if ($this->method() === 'PUT') $rule = Rule::unique('career_headquarter')->where(function ($query) {
            return $query->where('headquarter_id', $this->headquarter_id);
        })->ignore($this->career_id, 'career_id');

        return [
            'code' => 'required',
            'career_id' => ['required', $rule],
            'order' => ($this->method() === 'PUT' ?  'required' : ''),
            'state' => ($this->method() === 'PUT' ?  'required' : ''),
        ];
    }

    public function messages()
    {
        return [
            'code.required' => 'El :attribute es obligatoria',
            'career_id.required' => 'El :attribute es obligatorio',
            'career_id.unique' => 'Este :attribute ya existe',
            'order.required' => 'El :attribute es obligatorio.',
            'state.required' => 'El :attribute es obligatorio.',
        ];
    }

    public function attributes()
    {
        return [
            'code' => 'código',
            'career_id' => 'requisito',
            'order' => 'número de orden',
            'state' => 'estado'
        ];
    }
}
