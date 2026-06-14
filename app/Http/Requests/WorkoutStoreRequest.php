<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WorkoutStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\activities\Validation\ValidationRule|array<mixed>|string>
     */

    public function rules(): array
    {
        return [
            'name'      => 'required|string|max:255',
            'start'     => 'required|date',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O nome do programa de treino é obrigatório.',
            'start.required'   => 'A data de início do plano de treino é obrigatória.',
            'start.date'       => 'Insira uma data válida para o início do treino.'
        ];
    }
}
