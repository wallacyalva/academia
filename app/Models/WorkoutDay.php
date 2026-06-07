<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkoutDay extends Model
{
    protected $fillable = [
        'workout_id',
        'split',
        'day_week',
    ];

    /**
     * Relacionamento: Este dia de treino pertence a um programa/ficha de treino maior (N:1)
     * SQL: SELECT * FROM workouts WHERE id = $workoutDay->workout_id;
     */
    public function workout()
    {
        return $this->belongsTo(Workout::class, 'workout_id', 'id');
    }

    /**
     * Relacionamento: Um dia de treino específico possui múltiplos exercícios práticos escalados (1:N)
     * SQL: SELECT * FROM exercises WHERE workout_day_id = $workoutDay->id ORDER BY execution_order ASC;
     */
    public function exercises()
    {
        return $this->hasMany(Exercise::class, 'workout_day_id', 'id');
    }
}
