@extends('layouts.app')

@section('contenido')
<h1 class="h3 mb-3">Editar pregunta</h1>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.preguntas.update', $pregunta) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.preguntas._form')

            <button type="submit" class="btn btn-primary">Guardar cambios</button>
            <a href="{{ route('admin.preguntas.index', ['tema_id' => $pregunta->tema_id]) }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection