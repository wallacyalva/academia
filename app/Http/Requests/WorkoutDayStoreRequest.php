<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WorkoutDayStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'workout_id'    => 'required|integer|exists:workouts,id',
            'split'         => 'required|string|max:5',
            'day_week'      => 'nullable|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'workout_id.required' => 'O vínculo com uma ficha de treino é obrigatório.',
            'workout_id.exists'   => 'A ficha de treino informada não existe no banco de dados.',
            'split.required'      => 'A identificação da divisão (ex: A, B, C) é obrigatória.',
        ];
    }
}
