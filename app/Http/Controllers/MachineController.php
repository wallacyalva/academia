<?php

namespace App\Http\Controllers;

use App\Http\Actions\HandlePaginationAction;
use App\Http\Requests\DefaultPaginationRequest;
use App\Http\Utils\SanitizeUtil;
use App\Models\Machine;
use App\Services\MensageService;

class MachineController extends Controller
{
    public function index(DefaultPaginationRequest $request, Machine $machine)
    {
        $item = (object) $request->validated();
        $searchColumns = ['name'];

        $response = HandlePaginationAction::execute($request, $machine, $searchColumns);

        // Operação: READ
        // SQL: SELECT * FROM machines LIMIT ? OFFSET ?;
        $machines = $response->paginate($item->limit ?? 10);

        return MensageService::sucess("Aparelhos/Máquinas retornados.", $machines, true);
    }

    public function show(int $id)
    {
        $id = SanitizeUtil::sanitizeInt($id);

        // Operação: READ
        // SQL: SELECT * FROM machines WHERE id = ? LIMIT 1;
        $machine = Machine::find($id);

        if (!$machine) {
            return MensageService::error("Aparelho {$id} não encontrado.", 404);
        }

        return MensageService::sucess("Aparelho {$machine->id} encontrado.", $machine);
    }
}
