<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClientController;

Route::get('/', function () {
    return response()->json(['erro' => 'Não encontrado'], 404);
});

Route::post('/login', [AuthController::class, 'login']);


Route::middleware(['auth:api','validateApiToken','throttle:60,1'])->group(function () {
    Route::get("/user", [AuthController::class, 'user']);
    Route::get('/clientes', [ClientController::class, 'list']);
    Route::get('/cliente/{client}', [ClientController::class, 'show']);
    Route::post('/cliente', [ClientController::class, 'store']);
    Route::put('/cliente/{client}', [ClientController::class, 'update']);
    Route::delete('/cliente/{client}', [ClientController::class, 'destroy']);
    Route::post('/logout', [AuthController::class, 'logout']);
});
