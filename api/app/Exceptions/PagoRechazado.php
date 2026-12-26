<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

// Regla de negocio incumplida al registrar o anular un pago. El código es el estado HTTP.
class PagoRechazado extends Exception
{
    public function render(): JsonResponse
    {
        return response()->json(['message' => $this->getMessage()], $this->getCode());
    }

    // Es una respuesta esperada, no una falla. No va al log.
    public function report(): bool
    {
        return true;
    }
}
