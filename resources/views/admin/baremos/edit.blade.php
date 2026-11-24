@extends('layouts.app')

@section('contenido')
<h1 class="h3 mb-3">Editar tramo · {{ $prueba->nombre }}</h1>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.baremos.update', $baremo) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.baremos._form')

            <button type="submit" class="btn btn-primary">Guardar cambios</button>
            <a href="{{ route('admin.pruebas-fisicas.show', $prueba) }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection