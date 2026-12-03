@extends('layouts.app')

@section('titulo', 'Sin permiso · OpoTrack')

@section('contenido')
<div class="text-center py-5">
    <p class="display-1 fw-bold text-muted mb-0">403</p>
    <h1 class="h4 mb-3">No tienes permiso para ver esta página</h1>
    {{-- El mensaje que pusimos en abort_if (por ejemplo, "Este test no es tuyo.") --}}
    <p class="text-muted">{{ $exception->getMessage() ?: 'No tienes acceso a esta sección.' }}</p>
    <a href="{{ route('dashboard') }}" class="btn btn-dark">Volver al inicio</a>
</div>
@endsection