<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\TareaController;

// Proyectos
Route::get('/',                    [ProyectoController::class, 'index']);
Route::get('/crear',               [ProyectoController::class, 'crear']);
Route::post('/crear',              [ProyectoController::class, 'guardar']);
Route::get('/editar/{id}',         [ProyectoController::class, 'editar']);
Route::post('/editar/{id}',        [ProyectoController::class, 'actualizar']);
Route::get('/eliminar/{id}',       [ProyectoController::class, 'eliminar']);

// Clientes
Route::get('/clientes',            [ClienteController::class, 'index']);
Route::get('/crear_cliente',       [ClienteController::class, 'crear']);
Route::post('/crear_cliente',      [ClienteController::class, 'guardar']);
Route::get('/clientes/editar/{id}',[ClienteController::class, 'editar']);
Route::post('/clientes/editar/{id}',[ClienteController::class,'actualizar']);
Route::get('/clientes/eliminar/{id}',[ClienteController::class,'eliminar']);

// Tareas
Route::get('/tareas',              [TareaController::class, 'index']);
Route::get('/crear_tarea',         [TareaController::class, 'crear']);
Route::post('/crear_tarea',        [TareaController::class, 'guardar']);
Route::get('/tareas/editar/{id}',  [TareaController::class, 'editar']);
Route::post('/tareas/editar/{id}', [TareaController::class, 'actualizar']);
Route::get('/tareas/eliminar/{id}',[TareaController::class, 'eliminar']);

// Consultas
Route::get('/consulta1',           [ProyectoController::class, 'consulta1']);
Route::get('/consulta2',           [TareaController::class,    'consulta2']);