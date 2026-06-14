<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workout extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'start',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'start' => 'date',
    ];

    /**
     * Relacionamento: O treino pertence a um usuário/aluno (N:1)
     * SQL: SELECT * FROM users WHERE id = $workout->user_id;
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Relacionamento: Uma ficha de treino global possui várias divisões de dias (1:N)
     * SQL: SELECT * FROM workout_days WHERE workout_id = $workout->id;
     */
    public function workoutDays()
    {
        return $this->hasMany(WorkoutDay::class, 'workout_id', 'id');
    }
}
