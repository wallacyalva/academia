<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExerciseUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'workout_day_id'  => 'sometimes|integer|exists:workout_days,id',
            'movement_id'     => 'sometimes|integer|exists:movements,id',
            'sets'            => 'sometimes|integer|min:1',
            'reps'            => 'sometimes|string|max:50',
            'weight'          => 'sometimes|numeric|min:0',
            'rest_time'       => 'nullable|integer|min:0',
            'execution_order' => 'sometimes|integer|min:1',
        ];
    }
}
