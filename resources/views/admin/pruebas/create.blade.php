@extends('layouts.app')

@section('contenido')
<h1 class="h3 mb-3">Nueva prueba física</h1>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.pruebas-fisicas.store') }}" method="POST">
            @csrf
            @include('admin.pruebas._form')

            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('admin.pruebas-fisicas.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection