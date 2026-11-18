@extends('layouts.app')

@section('contenido')
<h1 class="h3 mb-3">Nuevo tema</h1>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.temas.store') }}" method="POST">
            @csrf
            @include('admin.temas._form')

            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('admin.temas.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection