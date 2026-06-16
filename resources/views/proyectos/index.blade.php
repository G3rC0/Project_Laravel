@extends('layouts.app')
@section('content')
<h2 class="text-primary mb-3">Lista de Proyectos</h2>
<a href="/crear" class="btn btn-success mb-3">Nuevo Proyecto</a>
<div class="card p-3">
<table class="table table-bordered table-hover">
    <thead>
        <tr><th>ID</th><th>Proyecto</th><th>Descripción</th><th>Cliente</th><th>Estado</th><th>Acciones</th></tr>
    </thead>
    <tbody>
    @foreach($proyectos as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->nombre }}</td>
            <td>{{ $p->descripcion }}</td>
            <td>{{ $p->cliente->nombre }}</td>
            <td>{{ $p->estado->nombre }}</td>
            <td>
                <a href="/editar/{{ $p->id }}" class="btn btn-warning btn-sm">Editar</a>
                <a href="/eliminar/{{ $p->id }}" class="btn btn-danger btn-sm"
                   onclick="return confirm('¿Eliminar?')">Eliminar</a>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection