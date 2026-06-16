@extends('layouts.app')
@section('content')
<h2 class="text-primary mb-3">Lista de Tareas</h2>
<a href="/crear_tarea" class="btn btn-success mb-3">Nueva Tarea</a>
<div class="card p-3">
<table class="table table-bordered table-hover">
    <thead>
        <tr><th>ID</th><th>Proyecto</th><th>Tarea</th><th>Asignado a</th><th>Fecha Entrega</th><th>Estado</th><th>Acciones</th></tr>
    </thead>
    <tbody>
    @foreach($tareas as $t)
        <tr>
            <td>{{ $t->id }}</td>
            <td>{{ $t->proyecto->nombre }}</td>
            <td>{{ $t->nombre }}</td>
            <td>{{ $t->asignado_a }}</td>
            <td>{{ $t->fecha_entrega }}</td>
            <td>{{ $t->estado->nombre }}</td>
            <td>
                <a href="/tareas/editar/{{ $t->id }}" class="btn btn-warning btn-sm">Editar</a>
                <a href="/tareas/eliminar/{{ $t->id }}" class="btn btn-danger btn-sm"
                   onclick="return confirm('¿Eliminar tarea?')">Eliminar</a>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection