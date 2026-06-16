@extends('layouts.app')
@section('content')
<h2 class="text-primary mb-3">Lista de Clientes</h2>
<a href="/crear_cliente" class="btn btn-success mb-3">Nuevo Cliente</a>
<div class="card p-3">
<table class="table table-bordered table-hover">
    <thead>
        <tr><th>ID</th><th>Nombre</th><th>Contacto</th><th>Acciones</th></tr>
    </thead>
    <tbody>
    @foreach($clientes as $c)
        <tr>
            <td>{{ $c->id }}</td>
            <td>{{ $c->nombre }}</td>
            <td>{{ $c->contacto }}</td>
            <td>
                <a href="/clientes/editar/{{ $c->id }}" class="btn btn-warning btn-sm">Editar</a>
                <a href="/clientes/eliminar/{{ $c->id }}" class="btn btn-danger btn-sm"
                   onclick="return confirm('¿Eliminar cliente?')">Eliminar</a>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection