<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrarPagoRequest;
use App\Services\PagoService;
use Illuminate\Http\JsonResponse;

class PagoController extends Controller
{
    // 201 si guardó un pago nuevo, 200 si la referencia ya estaba registrada (R7).
    public function store(RegistrarPagoRequest $request, int $id, PagoService $pagos): JsonResponse
    {
        $resultado = $pagos->registrar($id, $request->validated());

        return response()->json($resultado, $resultado['duplicado'] ? 200 : 201);
    }
}
