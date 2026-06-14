<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WorkoutDayUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'workout_id'            => 'sometimes|integer|exists:workouts,id',
            'split'                 => 'sometimes|string|max:5',
            'day_week'              => 'nullable|string|max:50',
        ];
    }
}
