<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Machine extends Model
{
    protected $fillable = [
        'name',
    ];

    /**
     * Relacionamento: Uma máquina pode estar associada a muitos movimentos (1:N)
     * SQL: SELECT * FROM movements WHERE machine_id = $machine->id;
     */
    public function movements()
    {
        return $this->hasMany(Movement::class, 'machine_id', 'id');
    }
}
