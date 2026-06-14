<?php

namespace App\Http\Controllers;

use App\Http\Actions\HandlePaginationAction;
use App\Http\Requests\DefaultPaginationRequest;
use App\Http\Requests\WorkoutStoreRequest;
use App\Http\Requests\WorkoutUpdateRequest;
use App\Http\Utils\SanitizeUtil;
use App\Models\Workout;
use App\Services\MensageService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class WorkoutController extends Controller
{
    public function index(DefaultPaginationRequest $request, Workout $workout)
    {
        $item = (object) $request->validated();
        $searchColumns = ['name'];
        $response = HandlePaginationAction::execute($request, $workout, $searchColumns);

        // Operação: READ
        // SQL: SELECT * FROM workouts WHERE user_id = ? LIMIT ? OFFSET ?;
        $workouts = $response
        // SQL: LEFT JOIN workout_days ON workouts.id = workout_days.workout_id
        ->leftJoin('workout_days', 'workouts.id', '=', 'workout_days.workout_id')
        // SQL: LEFT JOIN exercises ON workout_days.id = exercises.workout_day_id
        ->leftJoin('exercises', 'workout_days.id', '=', 'exercises.workout_day_id')
        ->where('user_id', Auth::id())
        ->paginate($item->limit ?? 10);

        return MensageService::sucess("Treinos retornados.", $workouts, true);
    }

    public function store(WorkoutStoreRequest $request)
    {
        try {
            DB::beginTransaction();

            $attributes = $request->validated();
            $attributes['user_id'] = Auth::id();

            // Operação: CREATE
            // SQL: INSERT INTO workouts (user_id, program_name, start_date, is_active, created_at, updated_at)
            //      VALUES (?, ?, ?, ?, ?, ?);
            $workout = Workout::create($attributes);

            $description = "Treino {$workout->id} '{$workout->program_name}' criado.";
            DB::commit();

            return MensageService::sucess($description, $workout);
        } catch (\Throwable $th) {
            DB::rollBack();
            return MensageService::throwable($th);
        }
    }

    public function show(int $id)
    {
        $id = SanitizeUtil::sanitizeInt($id);

        // Operação: READ
        // SQL: SELECT * FROM workouts WHERE id = ? AND user_id = ? LIMIT 1;
        $workout = Workout::with(['workoutDays.exercises'])->where('id', $id)
        ->where('user_id', Auth::id())
        ->first();

        if (!$workout) {
            return MensageService::error("Treino {$id} não encontrado ou acesso negado.", 404);
        }

        return MensageService::sucess("Treino {$workout->id} encontrado.", $workout);
    }

    public function update(WorkoutUpdateRequest $request, int $id)
    {
        $attributes = $request->validated();
        $id = SanitizeUtil::sanitizeInt($id);

        // Operação: READ (Busca antes de atualizar)
        // SQL: SELECT * FROM workouts WHERE id = ? AND user_id = ? LIMIT 1;
        $workout = Workout::where('id', $id)->where('user_id', Auth::id())->first();

        if (!$workout) {
            return MensageService::error("Treino com o código {$id} não encontrado.", 404);
        }

        try {
            DB::beginTransaction();

            // Operação: UPDATE
            // SQL: UPDATE workouts SET program_name = ?, start_date = ?, is_active = ?, updated_at = ? WHERE id = ?;
            $workout->update($attributes);

            $description = "Treino {$workout->id} '{$workout->program_name}' editado.";
            DB::commit();

            return MensageService::sucess($description, $workout);
        } catch (\Throwable $th) {
            DB::rollBack();
            return MensageService::throwable($th);
        }
    }

    public function destroy(int $id)
    {
        $id = SanitizeUtil::sanitizeInt($id);

        // Operação: READ (Busca para verificar existência/permissão antes de apagar)
        // SQL: SELECT * FROM workouts WHERE id = ? AND user_id = ? LIMIT 1;
        $workout = Workout::where('id', $id)->where('user_id', Auth::id())->first();

        if (!$workout) {
            return MensageService::error("Treino com o código {$id} não encontrado.", 404);
        }

        try {
            DB::beginTransaction();

            // Operação: DELETE
            // SQL: DELETE FROM workouts WHERE id = ?;
            $workout->delete();

            $description = "Treino {$workout->id} excluído.";
            DB::commit();

            return MensageService::sucess($description);
        } catch (\Throwable $th) {
            DB::rollBack();
            return MensageService::throwable($th);
        }
    }
}
