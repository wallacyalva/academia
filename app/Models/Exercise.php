<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    protected $fillable = [
        'workout_day_id',
        'movement_id',
        'sets',
        'reps',
        'weight',
        'rest_time',
        'order',
    ];

    /**
     * Relacionamento: O exercício pertence a um dia de treino específico (N:1)
     * SQL: SELECT * FROM workout_days WHERE id = $exercise->workout_day_id;
     */
    public function workoutDay()
    {
        return $this->belongsTo(WorkoutDay::class, 'workout_day_id', 'id');
    }

    /**
     * Relacionamento: O exercício prático aponta para o movimento conceitual do catálogo (N:1)
     * SQL: SELECT * FROM movements WHERE id = $exercise->movement_id;
     */
    public function movement()
    {
        return $this->belongsTo(Movement::class, 'movement_id', 'id');
    }
}
