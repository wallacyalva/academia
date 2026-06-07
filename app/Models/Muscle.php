<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Muscle extends Model
{
    protected $fillable = [
        'name',
    ];

    /**
     * Relacionamento: Um grupo muscular possui muitos movimentos/exercícios teóricos (1:N)
     * SQL: SELECT * FROM movements WHERE muscle_id = $muscle->id;
     */
    public function movements()
    {
        return $this->hasMany(Movement::class, 'muscle_id', 'id');
    }
}
