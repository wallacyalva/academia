<?php

namespace App\Http\Controllers;

use App\Http\Actions\HandlePaginationAction;
use App\Http\Requests\DefaultPaginationRequest;
use App\Http\Utils\SanitizeUtil;
use App\Models\Movement;
use App\Services\MensageService;

class MovementController extends Controller
{
    public function index(DefaultPaginationRequest $request, Movement $movement)
    {
        $item = (object) $request->validated();
        $searchColumns = ['name'];

        $response = HandlePaginationAction::execute($request, $movement, $searchColumns);

        // Faz o Join/Eager Load para trazer os dados das tabelas relacionadas
        $response->with(['muscle', 'machine']);

        // Operação: READ
        // SQL 1: SELECT * FROM movements LIMIT ? OFFSET ?;
        // SQL 2: SELECT * FROM muscles WHERE id IN (...);
        // SQL 3: SELECT * FROM machines WHERE id IN (...);
        $movements = $response->paginate($item->limit ?? 10);

        return MensageService::sucess("Movimentos retornados.", $movements, true);
    }

    public function show(int $id)
    {
        $id = SanitizeUtil::sanitizeInt($id);

        // Operação: READ
        // SQL 1: SELECT * FROM movements WHERE id = ? LIMIT 1;
        // SQL 2: SELECT * FROM muscles WHERE id = ?;
        // SQL 3: SELECT * FROM machines WHERE id = ?;
        $movement = Movement::with(['muscle', 'machine'])->find($id);

        if (!$movement) {
            return MensageService::error("Movimento {$id} não encontrado.", 404);
        }

        return MensageService::sucess("Movimento {$movement->id} encontrado.", $movement);
    }
}
