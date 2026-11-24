@extends('layouts.app')

@section('contenido')
<h1 class="h3 mb-3">Nuevo tramo · {{ $prueba->nombre }}</h1>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.pruebas-fisicas.baremos.store', $prueba) }}" method="POST">
            @csrf
            @include('admin.baremos._form')

            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('admin.pruebas-fisicas.show', $prueba) }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection