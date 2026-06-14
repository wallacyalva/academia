<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WorkoutController;
use App\Http\Controllers\WorkoutDayController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\MuscleController;
use App\Http\Controllers\MachineController;

// Rota auth para logar no sistema (login)
Route::prefix('/auth')->group(function () {
    // Requisição: POST /api/auth/login -> Autentica o usuário, verifica a senha e gera o token JWT/Bearer
    // Operação: READ (SQL: SELECT * FROM users WHERE email = ? LIMIT 1;)
    Route::post('login', [AuthController::class, 'login']);
});

//Rotas logadas que exige esta logado no sistema (logada)
Route::prefix('/v1')->middleware('auth:api')->group(function () {
    // Requisição: GET /api/v1/logout -> Desloga o usuário e invalida o token atual (na blacklist ou deletando do banco)
    // Operação: DELETE / UPDATE (SQL: DELETE FROM personal_access_tokens WHERE id = ?;) *O SQL exato depende do pacote de Auth usado.
    Route::get('logout',  [AuthController::class, 'logout']);

    // Requisição: GET /api/v1/refresh -> Renova um token que está prestes a expirar, retornando um novo
    // Operação: READ / CREATE (SQL: Lê o usuário logado e emite/registra um novo token válido)
    Route::get('refresh',  [AuthController::class, 'refresh']);

    // Requisição: GET /api/v1/me -> Retorna os dados de perfil do próprio usuário que fez a requisição
    // Operação: READ (SQL: SELECT * FROM users WHERE id = ? LIMIT 1;)
    Route::get('me',  [AuthController::class, 'me']);

    // Requisição: GET /api/workouts -> Lista todos os treinos do aluno
    // Operação: READ (SQL: SELECT * FROM workouts WHERE user_id = ?;)
    Route::get('/workouts', [WorkoutController::class, 'index']);

    // Requisição: POST /api/workouts -> Cria um novo programa de treino
    // Operação: CREATE (SQL: INSERT INTO workouts ...)
    Route::post('/workouts', [WorkoutController::class, 'store']);

    // Requisição: GET /api/workouts/{id} -> Exibe os detalhes de um treino específico
    // Operação: READ (SQL: SELECT * FROM workouts WHERE id = ?;)
    Route::get('/workouts/{id}', [WorkoutController::class, 'show']);

    // Requisição: PATCH /api/workouts/{id} -> Atualiza os dados de um treino (ex: nome ou se está ativo)
    // Operação: UPDATE (SQL: UPDATE workouts SET ... WHERE id = ?;)
    Route::patch('/workouts/{id}', [WorkoutController::class, 'update']);

    // Requisição: DELETE /api/workouts/{id} -> Exclui um treino do sistema
    // Operação: DELETE (SQL: DELETE FROM workouts WHERE id = ?;)
    Route::delete('/workouts/{id}', [WorkoutController::class, 'destroy']);

    // workout-days (Dias de treino)
    // Operação: READ (SQL: SELECT * FROM workout_days;)
    Route::get('/workout-days', [WorkoutDayController::class, 'index']);

    // Operação: READ (SQL: SELECT * FROM workout_days WHERE id = ?;)
    Route::get('/workout-days/{id}', [WorkoutDayController::class, 'show']);

    // Requisição: POST /api/workout-days -> Cria uma nova divisão/dia de treino
    // Operação: CREATE (SQL: INSERT INTO workout_days ...)
    Route::post('/workout-days', [WorkoutDayController::class, 'store']);

    // Requisição: PATCH /api/workout-days/{id} -> Modifica a identificação ou o dia sugerido
    // Operação: UPDATE (SQL: UPDATE workout_days SET ... WHERE id = ?;)
    Route::patch('/workout-days/{id}', [WorkoutDayController::class, 'update']);

    // Requisição: DELETE /api/workout-days/{id} -> Remove um dia específico da ficha
    // Operação: DELETE (SQL: DELETE FROM workout_days WHERE id = ?;)
    Route::delete('/workout-days/{id}', [WorkoutDayController::class, 'destroy']);

    // exercises (Dias de treino)
    // Operação: READ (SQL: SELECT * FROM exercises;)
    Route::get('/exercises', [ExerciseController::class, 'index']);

    // Operação: READ (SQL: SELECT * FROM exercises WHERE id = ?;)
    Route::get('/exercises/{id}', [ExerciseController::class, 'show']);

    // Requisição: POST /api/exercises -> Adiciona um exercício ao dia de treino
    // Operação: CREATE (SQL: INSERT INTO exercises ...)
    Route::post('/exercises', [ExerciseController::class, 'store']);

    // Requisição: PATCH /api/exercises/{id} -> Atualiza o peso ou repetições (Evolução de Carga)
    // Operação: UPDATE (SQL: UPDATE exercises SET peso = ?, repeticoes = ? WHERE id = ?;)
    Route::patch('/exercises/{id}', [ExerciseController::class, 'update']);

    // Requisição: DELETE /api/exercises/{id} -> Remove o exercício daquela ficha
    // Operação: DELETE (SQL: DELETE FROM exercises WHERE id = ?;)
    Route::delete('/exercises/{id}', [ExerciseController::class, 'destroy']);

    // MOVEMENTS (Exercícios do Catálogo)
    // Operação: READ (SQL: SELECT * FROM movements;)
    Route::get('/movements', [MovementController::class, 'index']);
    // Operação: READ (SQL: SELECT * FROM movements WHERE id = ?;)
    Route::get('/movements/{id}', [MovementController::class, 'show']);

    // MUSCLES (Grupos Musculares)
    // Operação: READ (SQL: SELECT * FROM muscles;)
    Route::get('/muscles', [MuscleController::class, 'index']);
    // Operação: READ (SQL: SELECT * FROM muscles WHERE id = ?;)
    Route::get('/muscles/{id}', [MuscleController::class, 'show']);

    // MACHINES (Aparelhos)
    // Operação: READ (SQL: SELECT * FROM machines;)
    Route::get('/machines', [MachineController::class, 'index']);

    // Operação: READ (SQL: SELECT * FROM machines WHERE id = ?;)
    Route::get('/machines/{id}', [MachineController::class, 'show']);
});
