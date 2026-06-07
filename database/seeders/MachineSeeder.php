<?php

namespace Database\Seeders;

use App\Models\Machine;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class MachineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(database_path('seeders/json/machines.json'));
        $data = json_decode($json);

        foreach ($data as $item) {

            $array = [
                "name" => $item->name
            ];

            // O método create() monta e executa um INSERT adicionando automaticamente os timestamps.
            //
            // SQL: INSERT INTO machines (name, created_at, updated_at)
            //      VALUES (?, 'YYYY-MM-DD HH:MM:SS', 'YYYY-MM-DD HH:MM:SS');
            Machine::create($array);
        }
    }
}
