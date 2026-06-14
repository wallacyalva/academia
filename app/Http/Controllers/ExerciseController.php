<?php

namespace App\Http\Controllers;

use App\Http\Actions\HandlePaginationAction;
use App\Http\Requests\ExerciseStoreRequest;
use App\Http\Requests\ExerciseUpdateRequest;
use App\Http\Requests\DefaultPaginationRequest;
use App\Http\Utils\SanitizeUtil;
use App\Models\Exercise;
use App\Services\MensageService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ExerciseController extends Controller
{
    public function index(DefaultPaginationRequest $request, Exercise $exercise)
    {
        $item = (object) $request->validated();
        $searchColumns = ['reps', 'weight'];
        $response = HandlePaginationAction::execute($request, $exercise, $searchColumns);

        $response = $response->with(['movement'])
            ->whereHas('workoutDay.workout', function ($query) {
                $query->where('user_id', Auth::id());
            });

        // SQL gerado usando subqueries:
        // SELECT * FROM `exercises`
        // WHERE EXISTS (
        //     SELECT * FROM `workout_days`
        //     INNER JOIN `workouts` ON `workout_days`.`workout_id` = `workouts`.`id`
        //     WHERE `exercises`.`workout_day_id` = `workout_days`.`id`
        //     AND `workouts`.`user_id` = ?
        // ) LIMIT ? OFFSET ?;

        $exercises = $response->paginate($item->limit ?? 10);

        return MensageService::sucess("Exercícios listados com sucesso.", $exercises,true);
    }

    public function show(int $id)
    {
        $id = SanitizeUtil::sanitizeInt($id);

        $exerciseDetails = Exercise::with(['movement'])
            ->where('id', $id)
            ->whereHas('workoutDay.workout', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->first();

        // SQL: SELECT * FROM `exercises` WHERE `id` = ? AND EXISTS (...INNER JOIN... WHERE user_id = ?) LIMIT 1;

        if (!$exerciseDetails) {
            return MensageService::error("Exercício não encontrado ou não pertence a você.", 404);
        }

        return MensageService::sucess("Detalhes do exercício.", $exerciseDetails);
    }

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

            return MensageService::sucess($description, $exercise);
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
