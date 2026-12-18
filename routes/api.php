<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;

// Listar eventos
Route::get('/events', [EventController::class, 'index']);

// Registrar evento
Route::post('/events', [EventController::class, 'store']);

// Mostrar evento específico
Route::get('/events/{id}', [EventController::class, 'show']);

// Actualizar evento
Route::put('/events/{id}', [EventController::class, 'update']);
Route::patch('/events/{id}', [EventController::class, 'update']);

// Eliminar evento
Route::delete('/events/{id}', [EventController::class, 'destroy']);
