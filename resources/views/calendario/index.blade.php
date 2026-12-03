@extends('layouts.app')

@section('titulo', 'Calendario · OpoTrack')

@section('contenido')
<h1 class="h3 mb-3">Calendario de estudio</h1>

{{-- Planificar una sesión --}}
<div class="card mb-4">
    <div class="card-body">
        <h2 class="h6 mb-3">Planificar una sesión</h2>
        <form method="POST" action="{{ route('calendario.store') }}" class="row g-2 align-items-start">
            @csrf
            <div class="col-md-6">
                <select name="tema_id" class="form-select @error('tema_id') is-invalid @enderror">
                    <option value="">-- Tema a estudiar --</option>
                    @foreach (['general' => 'Temario general', 'especifico' => 'Temario específico'] as $tipo => $etiqueta)
                        <optgroup label="{{ $etiqueta }}">
                            @foreach ($temas->where('tipo', $tipo) as $tema)
                                <option value="{{ $tema->id }}" @selected(old('tema_id') == $tema->id)>
                                    Tema {{ $tema->numero }}: {{ $tema->titulo }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
                @error('tema_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <input type="date" name="fecha" min="{{ now()->toDateString() }}"
                       class="form-control @error('fecha') is-invalid @enderror"
                       value="{{ old('fecha', now()->toDateString()) }}">
                @error('fecha') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100">Planificar</button>
            </div>
        </form>
    </div>
</div>

{{-- Navegación entre semanas --}}
<div class="d-flex justify-content-between align-items-center mb-2">
    <a href="{{ route('calendario.index', ['semana' => $lunes->copy()->subWeek()->toDateString()]) }}"
       class="btn btn-sm btn-outline-dark">&laquo; Anterior</a>
    <div class="text-center">
        <div class="fw-semibold">Semana del {{ $lunes->format('d/m') }} al {{ $domingo->format('d/m/Y') }}</div>
        <a href="{{ route('calendario.index') }}" class="small">Ir a esta semana</a>
    </div>
    <a href="{{ route('calendario.index', ['semana' => $lunes->copy()->addWeek()->toDateString()]) }}"
       class="btn btn-sm btn-outline-dark">Siguiente &raquo;</a>
</div>

<p class="small text-muted text-center mb-3">
    {{ $completadas }} de {{ $total }} sesiones completadas esta semana
</p>

{{-- Los 7 días --}}
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3">
    @foreach ($dias as $dia)
        @php
            $suyas = $porDia->get($dia->toDateString(), collect());
            $esHoy = $dia->isToday();
        @endphp
        <div class="col">
            <div class="card h-100 {{ $esHoy ? 'border-dark border-2' : '' }}">
                <div class="card-header {{ $esHoy ? 'bg-dark text-white' : '' }}">
                    {{ ucfirst($dia->translatedFormat('l j \d\e F')) }}
                    @if ($esHoy) <span class="badge text-bg-light ms-1">Hoy</span> @endif
                </div>
                <ul class="list-group list-group-flush">
                    @forelse ($suyas as $sesion)
                        @php
                            // Una sesión de un día que ya ha pasado y no se completó
                            $noHecha = ! $sesion->completada && $dia->isPast() && ! $esHoy;
                        @endphp
                        <li class="list-group-item d-flex align-items-start gap-2">
                            {{-- Marcar / desmarcar como completada --}}
                            <form method="POST" action="{{ route('calendario.completar', $sesion) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="btn btn-sm {{ $sesion->completada ? 'btn-success' : 'btn-outline-secondary' }}"
                                        title="{{ $sesion->completada ? 'Marcar como pendiente' : 'Marcar como completada' }}">
                                    {{ $sesion->completada ? '✔' : '○' }}
                                </button>
                            </form>

                            <div class="flex-grow-1 small {{ $sesion->completada ? 'text-decoration-line-through text-muted' : '' }}">
                                <strong>Tema {{ $sesion->tema->numero }}</strong>
                                ({{ $sesion->tema->tipo === 'general' ? 'G' : 'E' }})<br>
                                {{ $sesion->tema->titulo }}
                                @if ($noHecha)
                                    <br><span class="text-danger">No hecha</span>
                                @endif
                            </div>

                            <form method="POST" action="{{ route('calendario.destroy', $sesion) }}"
                                  onsubmit="return confirm('¿Eliminar esta sesión?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-link text-danger p-0" title="Eliminar">✕</button>
                            </form>
                        </li>
                    @empty
                        <li class="list-group-item small text-muted">Sin sesiones</li>
                    @endforelse
                </ul>
            </div>
        </div>
    @endforeach
</div>
@endsection