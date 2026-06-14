<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExerciseStoreRequest;
use App\Http\Requests\ExerciseUpdateRequest;
use App\Http\Utils\SanitizeUtil;
use App\Models\Exercise;
use App\Services\MensageService;
use Illuminate\Support\Facades\DB;

class ExerciseController extends Controller
{
    public function store(ExerciseStoreRequest $request)
    {
        try {
            DB::beginTransaction();

            $attributes = $request->validated();

            // Operação: CREATE
            // SQL: INSERT INTO exercises (workout_day_id, movement_id, sets, reps, weight, rest_time, execution_order, created_at, updated_at)
            //      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?);
            $exercise = Exercise::create($attributes);

            $description = "Exercício {$exercise->id} adicionado ao treino.";
            DB::commit();

            return MensageService::sucess($description, $exercise, true);
        } catch (\Throwable $th) {
            DB::rollBack();
            return MensageService::throwable($th);
        }
    }

    public function update(ExerciseUpdateRequest $request, int $id)
    {
        $attributes = $request->validated();
        $id = SanitizeUtil::sanitizeInt($id);

        // Operação: READ
        // SQL: SELECT * FROM exercises WHERE id = ? LIMIT 1;
        $exercise = Exercise::find($id);

        if (!$exercise) {
            return MensageService::error("Exercício com o código {$id} não encontrado.", 404);
        }

        try {
            DB::beginTransaction();

            // Operação: UPDATE
            // SQL: UPDATE exercises SET sets = ?, reps = ?, weight = ?, rest_time = ?, updated_at = ? WHERE id = ?;
            $exercise->update($attributes);

            $description = "Carga/Séries do exercício {$exercise->id} atualizadas.";
            DB::commit();

            return MensageService::sucess($description, $exercise);
        } catch (\Throwable $th) {
            DB::rollBack();
            return MensageService::throwable($th);
        }
    }

    public function destroy(int $id)
    {
        $id = SanitizeUtil::sanitizeInt($id);

        // Operação: READ
        // SQL: SELECT * FROM exercises WHERE id = ? LIMIT 1;
        $exercise = Exercise::find($id);

        if (!$exercise) {
            return MensageService::error("Exercício com o código {$id} não encontrado.", 404);
        }

        try {
            DB::beginTransaction();

            // Operação: DELETE
            // SQL: DELETE FROM exercises WHERE id = ?;
            $exercise->delete();

            $description = "Exercício {$exercise->id} excluído da ficha.";
            DB::commit();

            return MensageService::sucess($description);
        } catch (\Throwable $th) {
            DB::rollBack();
            return MensageService::throwable($th);
        }
    }
}
