@extends('layouts.app')
@section('content')
<h2 class="text-primary mb-3">Clientes y sus Proyectos</h2>
<div class="card p-3">
<table class="table table-bordered table-hover">
    <thead>
        <tr><th>Cliente</th><th>Total Proyectos</th></tr>
    </thead>
    <tbody>
    @foreach($resultados as $r)
        <tr>
            <td>{{ $r->cliente }}</td>
            <td>{{ $r->total_proyectos }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection