<?php

namespace App\Http\Controllers;

use App\Http\Requests\WorkoutDayStoreRequest;
use App\Http\Requests\WorkoutDayUpdateRequest;
use App\Http\Utils\SanitizeUtil;
use App\Models\WorkoutDay;
use App\Services\MensageService;
use Illuminate\Support\Facades\DB;

class WorkoutDayController extends Controller
{
    public function store(WorkoutDayStoreRequest $request)
    {
        try {
            DB::beginTransaction();

            $attributes = $request->validated();

            // Operação: CREATE
            // SQL: INSERT INTO workout_days (workout_id, split, suggested_day_of_week, created_at, updated_at)
            //      VALUES (?, ?, ?, ?, ?);
            $workoutDay = WorkoutDay::create($attributes);

            $description = "Dia de treino {$workoutDay->split} criado com sucesso.";
            DB::commit();

            return MensageService::sucess($description, $workoutDay, true);
        } catch (\Throwable $th) {
            DB::rollBack();
            return MensageService::throwable($th);
        }
    }

    public function update(WorkoutDayUpdateRequest $request, int $id)
    {
        $attributes = $request->validated();
        $id = SanitizeUtil::sanitizeInt($id);

        // Operação: READ
        // SQL: SELECT * FROM workout_days WHERE id = ? LIMIT 1;
        $workoutDay = WorkoutDay::find($id);

        if (!$workoutDay) {
            return MensageService::error("Dia de treino com o código {$id} não encontrado.", 404);
        }

        try {
            DB::beginTransaction();

            // Operação: UPDATE
            // SQL: UPDATE workout_days SET split = ?, suggested_day_of_week = ?, updated_at = ? WHERE id = ?;
            $workoutDay->update($attributes);

            $description = "Dia de treino {$workoutDay->split} atualizado.";
            DB::commit();

            return MensageService::sucess($description, $workoutDay);
        } catch (\Throwable $th) {
            DB::rollBack();
            return MensageService::throwable($th);
        }
    }

    public function destroy(int $id)
    {
        $id = SanitizeUtil::sanitizeInt($id);

        // Operação: READ
        // SQL: SELECT * FROM workout_days WHERE id = ? LIMIT 1;
        $workoutDay = WorkoutDay::find($id);

        if (!$workoutDay) {
            return MensageService::error("Dia de treino com o código {$id} não encontrado.", 404);
        }

        try {
            DB::beginTransaction();

            // Operação: DELETE
            // SQL: DELETE FROM workout_days WHERE id = ?;
            $workoutDay->delete();

            $description = "Dia de treino {$workoutDay->id} excluído da ficha.";
            DB::commit();

            return MensageService::sucess($description);
        } catch (\Throwable $th) {
            DB::rollBack();
            return MensageService::throwable($th);
        }
    }
}
