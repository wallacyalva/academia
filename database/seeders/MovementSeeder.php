<?php

namespace Database\Seeders;

use App\Models\Movement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class MovementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(database_path('seeders/json/movements.json'));
        $data = json_decode($json);

        foreach ($data as $item) {

            $array = [
                "name" => $item->name,
                "muscle_id" => isset($item->muscle_id) ? $item->muscle_id : null,
                "machine_id" => isset($item->machine_id) ? $item->machine_id : null,
            ];

            // O método create() monta e executa um INSERT adicionando automaticamente os timestamps.
            //
            // SQL: INSERT INTO movements (name, muscle_id, machine_id, created_at, updated_at)
            //      VALUES (?, ?, ?, 'YYYY-MM-DD HH:MM:SS', 'YYYY-MM-DD HH:MM:SS');
            Movement::create($array);
        }
    }
}
