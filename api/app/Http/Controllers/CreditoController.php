<?php

namespace App\Http\Controllers;

use App\Http\Requests\CrearCreditoRequest;
use App\Http\Requests\ListarCreditosRequest;
use App\Services\CreditoService;
use Illuminate\Http\JsonResponse;

class CreditoController extends Controller
{
    public function __construct(private readonly CreditoService $creditos) {}

    public function index(ListarCreditosRequest $request): JsonResponse
    {
        return response()->json(
            $this->creditos->listar((string) $request->query('cedula'), $request->query('activos') === '1')
        );
    }

    public function store(CrearCreditoRequest $request): JsonResponse
    {
        $id = $this->creditos->crear($request->validated());

        return response()->json($this->creditos->ver($id), 201);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json($this->creditos->ver($id));
    }
}
