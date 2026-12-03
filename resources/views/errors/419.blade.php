@extends('layouts.app')

@section('titulo', 'Página caducada · OpoTrack')

@section('contenido')
<div class="text-center py-5">
    <p class="display-1 fw-bold text-muted mb-0">419</p>
    <h1 class="h4 mb-3">La página ha caducado</h1>
    <p class="text-muted">Por seguridad, los formularios caducan pasado un tiempo. Vuelve atrás, recarga la página e inténtalo otra vez.</p>
    <a href="{{ route('dashboard') }}" class="btn btn-dark">Volver al inicio</a>
</div>
@endsection