<?php

namespace Database\Seeders;

use App\Models\Exercise;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ExerciseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(database_path('seeders/json/exercises.json'));
        $data = json_decode($json);

        foreach ($data as $item) {

            $array = [
                'workout_day_id'    => $item->workout_day_id,
                'movement_id'       => $item->movement_id,
                'sets'              => $item->sets,
                'reps'              => $item->reps,
                'weight'            => $item->weight,
                'rest_time'         => $item->rest_time,
                'order'             => $item->order
            ];

            // O método create() monta e executa um INSERT adicionando automaticamente os timestamps.
            // SQL: INSERT INTO exercises (workout_day_id, movement_id, sets, reps, weight, rest_time, order, created_at, updated_at) VALUES (...);
            Exercise::create($array);
        }
    }
}
