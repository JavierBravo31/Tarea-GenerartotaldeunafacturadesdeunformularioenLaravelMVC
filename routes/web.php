<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FacturaController;

// Redirige la raíz (/) al formulario de factura
Route::get('/', [FacturaController::class, 'index']);

// Ruta para mostrar el formulario de factura
Route::get('/factura', [FacturaController::class, 'index']);

// Ruta para procesar el formulario
Route::post('/factura', [FacturaController::class, 'calcular']);
