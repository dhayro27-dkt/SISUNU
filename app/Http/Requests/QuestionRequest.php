<?php

namespace App\Http\Requests;

use App\Models\Alternative;
use Illuminate\Validation\Factory as ValidationFactory;
use Illuminate\Foundation\Http\FormRequest;

class QuestionRequest extends FormRequest
{

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct(ValidationFactory $validationFactory)
    {
        // $validationFactory->extend(
        //     'statusQuestion',
        //     function($attribute, $value, $parameters){
        //         $alternative = Alternative::where('other_question_id', $parameters[0])->count();
        //         if($alternative && $value != 2) return false;
        //         return true;
        //     }
        // );
    }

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
            'ask' => 'required',
            'orientation' => 'required',
            'type' => 'required',
            'type_alternative' => 'required',
            // 'state' =>  'required|statusQuestion:'.$this->id,
            'state' =>  'required',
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
            'ask.required' => 'La :attribute es obligatoria',
            'orientation.required' => 'La :attribute es obligatorio',
            'type.required' => 'La :attribute es obligatorio',
            'type_alternative.required' => 'El :attribute es obligatorio',
            'state.required' => 'El :attribute es obligatorio',
            // 'status_question' => 'La pregunta no debe estar relacionado con una alternativa',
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
            'ask' => 'pregunta',
            'orientation' => 'orientación de las alternativas',
            'type' => 'tipo de pregunta',
            'type_alternative' => 'tipo de alternativa',
            'state' => 'estado',
        ];
    }
}
