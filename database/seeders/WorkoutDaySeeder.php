<?php

namespace Database\Seeders;

use App\Models\WorkoutDay;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class WorkoutDaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(database_path('seeders/json/workout_days.json'));
        $data = json_decode($json);

        foreach ($data as $item) {

            $array = [
                'workout_id'=> $item->workout_id,
                'split'     => $item->split,
                'day_week'  => $item->day_week
            ];

            // O método create() monta e executa um INSERT adicionando automaticamente os timestamps.
            // SQL: INSERT INTO workout_days (workout_id, split, day_week, created_at, updated_at) VALUES (...);
            WorkoutDay::create($array);
        }
    }
}
