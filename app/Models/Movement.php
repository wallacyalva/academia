<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movement extends Model
{
    protected $fillable = [
        'name',
        'muscle_id',
        'machine_id',
    ];

    /**
     * Relacionamento: O movimento pertence a um músculo específico (N:1)
     * SQL: SELECT * FROM muscles WHERE id = $movement->muscle_id;
     */
    public function muscle()
    {
        return $this->belongsTo(Muscle::class, 'muscle_id', 'id');
    }

    /**
     * Relacionamento: O movimento pertence/usa uma máquina (N:1 - Opcional)
     * SQL: SELECT * FROM machines WHERE id = $movement->machine_id;
     */
    public function machine()
    {
        return $this->belongsTo(Machine::class, 'machine_id', 'id');
    }

    /**
     * Relacionamento: Um movimento conceitual aparece em muitos exercícios práticos de usuários (1:N)
     * SQL: SELECT * FROM exercises WHERE movement_id = $movement->id;
     */
    public function exercises()
    {
        return $this->hasMany(Exercise::class, 'movement_id', 'id');
    }
}
