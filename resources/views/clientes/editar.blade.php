@extends('layouts.app')
@section('content')
<h2 class="text-warning mb-3">Editar Cliente</h2>
<form action="/clientes/editar/{{ $cliente->id }}" method="POST" class="w-50 card p-4">
    @csrf
    <div class="mb-3">
        <label class="form-label">Nombre:</label>
        <input type="text" name="nombre" value="{{ $cliente->nombre }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Contacto:</label>
        <input type="text" name="contacto" value="{{ $cliente->contacto }}" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-warning">Actualizar</button>
    <a href="/clientes" class="btn btn-secondary">Cancelar</a>
</form>
@endsection