<?php

namespace Database\Seeders;

use App\Models\Workout;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class WorkoutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(database_path('seeders/json/workouts.json'));
        $data = json_decode($json);

        foreach ($data as $item) {

            $array = [
                'user_id'   => $item->user_id,
                'name'      => $item->name,
                'start'     => $item->start,
                'active'    => $item->active,
            ];

            // O método create() monta e executa um INSERT adicionando automaticamente os timestamps.
            // SQL: INSERT INTO workouts (user_id, name, start, active, created_at, updated_at) VALUES (...);
            Workout::create($array);
        }
    }
}
