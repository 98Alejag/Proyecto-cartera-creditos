<?php

use App\Http\Controllers\CreditoController;
use App\Http\Controllers\PagoController;
use Illuminate\Support\Facades\Route;

// Laravel agrega el prefijo /api a estas rutas.
Route::get('/creditos', [CreditoController::class, 'index']);
Route::post('/creditos', [CreditoController::class, 'store']);
Route::get('/creditos/{id}', [CreditoController::class, 'show'])->whereNumber('id');
Route::post('/creditos/{id}/pagos', [PagoController::class, 'store'])->whereNumber('id');
