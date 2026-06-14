<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExerciseStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'workout_day_id'  => 'required|integer|exists:workout_days,id',
            'movement_id'     => 'required|integer|exists:movements,id',
            'sets'            => 'required|integer|min:1',
            'reps'            => 'required|string|max:50',
            'weight'          => 'required|numeric|min:0',
            'rest_time'       => 'nullable|integer|min:0',
            'order' => 'nullable|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'workout_day_id.required' => 'É necessário informar a qual dia de treino este exercício pertence.',
            'workout_day_id.exists'   => 'O dia de treino selecionado é inválido.',
            'movement_id.required'    => 'Você precisa selecionar um movimento do catálogo técnico.',
            'movement_id.exists'      => 'O movimento selecionado não existe no catálogo.',
            'sets.required'           => 'A quantidade de séries é obrigatória.',
            'reps.required'           => 'O número ou alvo de repetições é obrigatório.',
            'weight.required'         => 'A carga inicial do exercício deve ser informada.',
        ];
    }
}
