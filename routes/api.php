<?php

use App\Http\Controllers\Api\EmpresaController;
use App\Http\Controllers\Api\PersonalController;
use App\Http\Controllers\Api\ConvocatoriaController;
use App\Http\Controllers\Api\PropuestaController;
use App\Http\Controllers\Api\FormularioController;
use Illuminate\Support\Facades\Route;

Route::apiResource('empresas', EmpresaController::class);
Route::apiResource('personal', PersonalController::class);
Route::apiResource('convocatorias', ConvocatoriaController::class);
Route::apiResource('propuestas', PropuestaController::class);
Route::apiResource('formularios', FormularioController::class);