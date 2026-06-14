<?php

namespace App\Http\Controllers;

use App\Http\Actions\HandlePaginationAction;
use App\Http\Requests\DefaultPaginationRequest;
use App\Http\Utils\SanitizeUtil;
use App\Models\Muscle;
use App\Services\MensageService;

class MuscleController extends Controller
{
    public function index(DefaultPaginationRequest $request, Muscle $muscle)
    {
        $item = (object) $request->validated();
        $searchColumns = ['name'];

        $response = HandlePaginationAction::execute($request, $muscle, $searchColumns);

        // Operação: READ
        // SQL: SELECT * FROM muscles LIMIT ? OFFSET ?;
        $muscles = $response->paginate($item->limit ?? 10);

        return MensageService::sucess("Grupos musculares retornados.", $muscles, true);
    }

    public function show(int $id)
    {
        $id = SanitizeUtil::sanitizeInt($id);

        // Operação: READ
        // SQL: SELECT * FROM muscles WHERE id = ? LIMIT 1;
        $muscle = Muscle::find($id);

        if (!$muscle) {
            return MensageService::error("Grupo muscular {$id} não encontrado.", 404);
        }

        return MensageService::sucess("Grupo muscular {$muscle->id} encontrado.", $muscle);
    }
}
