@extends('layouts.app')

@section('contenido')
<h1 class="h3 mb-4">Panel de administración</h1>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h5">Temas</h2>
                <p class="text-muted">Crear, editar y eliminar los temas del temario.</p>
                <a href="{{ route('admin.temas.index') }}" class="btn btn-primary">Gestionar temas</a>
            </div>
        </div>
    </div>
</div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h5">Preguntas</h2>
                <p class="text-muted">Crear, editar y eliminar las preguntas de cada tema.</p>
                <a href="{{ route('admin.preguntas.index') }}" class="btn btn-primary">Gestionar preguntas</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h5">Pruebas físicas</h2>
                <p class="text-muted">Pruebas físicas y sus baremos para hombres y mujeres.</p>
                <a href="{{ route('admin.pruebas-fisicas.index') }}" class="btn btn-primary">Gestionar pruebas</a>
            </div>
        </div>
    </div>

@endsection