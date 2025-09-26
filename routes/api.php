<?php

use App\Http\Controllers\MedicoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/medico', [MedicoController::class, 'index']);
Route::post('/medico', [MedicoController::class, 'store']);
Route::get('/medico', [MedicoController::class, 'show']);
Route::put('/medico', [MedicoController::class, 'update']);
Route::delete('/medico', [MedicoController::class, 'delete']);

