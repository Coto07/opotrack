@extends('layouts.app')

@section('titulo', 'Inicio · OpoTrack')

@section('contenido')
    <h1 class="h3">Hola, {{ auth()->user()->name }}</h1>
    <p class="text-muted">Aquí irá tu panel de progreso.</p>
@endsection