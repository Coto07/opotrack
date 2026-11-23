@extends('layouts.app')

@section('contenido')
<h1 class="h3 mb-3">Nueva pregunta</h1>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.preguntas.store') }}" method="POST">
            @csrf
            @include('admin.preguntas._form')

            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('admin.preguntas.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection