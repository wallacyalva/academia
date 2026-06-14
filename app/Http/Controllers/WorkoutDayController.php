<?php

namespace App\Http\Controllers;

use App\Http\Actions\HandlePaginationAction;
use App\Http\Requests\WorkoutDayStoreRequest;
use App\Http\Requests\WorkoutDayUpdateRequest;
use App\Http\Requests\DefaultPaginationRequest;
use App\Http\Utils\SanitizeUtil;
use App\Models\WorkoutDay;
use App\Services\MensageService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class WorkoutDayController extends Controller
{
    public function index(DefaultPaginationRequest $request, WorkoutDay $workoutDay)
    {
        $item = (object) $request->validated();
        $searchColumns = ['split', 'suggested_day_of_week'];
        $response = HandlePaginationAction::execute($request, $workoutDay, $searchColumns);

        // SQL gerado por baixo dos panos pelo Eloquent:
        // SELECT * FROM `workout_days`
        // WHERE EXISTS (
        //     SELECT * FROM `workouts`
        //     WHERE `workout_days`.`workout_id` = `workouts`.`id`
        //     AND `user_id` = ?
        // ) LIMIT ? OFFSET ?;

        $response = $response->with(['exercises'])
            ->whereHas('workout', function ($query) {
                $query->where('user_id', Auth::id());
        });

        $workoutDays = $response->paginate($item->limit ?? 10);

        return MensageService::sucess("Dias de treino listados com sucesso.", $workoutDays, true);
    }

    public function show(int $id)
    {
        $id = SanitizeUtil::sanitizeInt($id);

        // SQL: SELECT * FROM `workout_days` WHERE `id` = ? AND EXISTS (SELECT * FROM `workouts` WHERE `workout_days`.`workout_id` = `workouts`.`id` AND `user_id` = ?) LIMIT 1;
        $day = WorkoutDay::with(['exercises'])
            ->where('id', $id)
            ->whereHas('workout', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->first();


        if (!$day) {
            return MensageService::error("Dia de treino não encontrado ou não pertence a você.", 404);
        }

        return MensageService::sucess("Detalhes do dia de treino.", $day);
    }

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

            return MensageService::sucess($description, $workoutDay);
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
