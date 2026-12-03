@extends('layouts.app')

@section('titulo', 'Página no encontrada · OpoTrack')

@section('contenido')
<div class="text-center py-5">
    <p class="display-1 fw-bold text-muted mb-0">404</p>
    <h1 class="h4 mb-3">Esta página no existe</h1>
    <p class="text-muted">Puede que la dirección esté mal escrita o que lo que buscas se haya borrado.</p>
    <a href="{{ route('dashboard') }}" class="btn btn-dark">Volver al inicio</a>
</div>
@endsection