<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\TareaController;

// Proyectos
Route::get('/',                      [ProyectoController::class, 'index']);
Route::get('/crear',                 [ProyectoController::class, 'crear']);
Route::post('/crear',                [ProyectoController::class, 'guardar']);
Route::get('/editar/{id}',           [ProyectoController::class, 'editar']);
Route::post('/editar/{id}',          [ProyectoController::class, 'actualizar']);
Route::get('/eliminar/{id}',         [ProyectoController::class, 'eliminar']);

// Clientes
Route::get('/crear_cliente',         [ClienteController::class, 'crear']);
Route::post('/crear_cliente',        [ClienteController::class, 'guardar']);

// Tareas
Route::get('/crear_tarea',           [TareaController::class, 'crear']);
Route::post('/crear_tarea',          [TareaController::class, 'guardar']);

// Consultas
Route::get('/consulta1',             [ProyectoController::class, 'consulta1']);
Route::get('/consulta2',             [TareaController::class,   'consulta2']);