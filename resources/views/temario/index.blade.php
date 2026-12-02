@extends('layouts.app')

@section('titulo', 'Mi temario · OpoTrack')

@section('contenido')
<h1 class="h3 mb-3">Mi temario</h1>

{{-- Barra de progreso --}}
<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-2">
            <span class="fw-semibold">Temas dominados</span>
            <span class="fw-bold">{{ $resumen['porcentaje'] }} %</span>
        </div>
        <div class="progress" style="height: 20px;" role="progressbar"
             aria-valuenow="{{ $resumen['porcentaje'] }}" aria-valuemin="0" aria-valuemax="100">
            <div class="progress-bar bg-success" style="width: {{ $resumen['porcentaje'] }}%"></div>
        </div>
        <div class="small text-muted mt-2">
            {{ $resumen['dominados'] }} dominados · {{ $resumen['en_estudio'] }} en estudio ·
            {{ $resumen['pendientes'] }} pendientes (de {{ $resumen['total'] }} temas)
        </div>
    </div>
</div>

{{-- Una tabla para el temario general y otra para el específico --}}
@foreach (['general' => 'Temario general', 'especifico' => 'Temario específico'] as $tipo => $titulo)
    <div class="card mb-4">
        <div class="card-header fw-semibold">{{ $titulo }}</div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <tbody>
                    @forelse ($temas->where('tipo', $tipo) as $tema)
                        @php
                            $estado = $estados[$tema->id] ?? 'pendiente';
                            $borde = ['pendiente' => 'border-secondary', 'en_estudio' => 'border-warning', 'dominado' => 'border-success'][$estado];
                        @endphp
                        <tr>
                            <td class="text-nowrap fw-semibold" style="width: 90px;">Tema {{ $tema->numero }}</td>
                            <td>{{ $tema->titulo }}</td>
                            <td style="width: 170px;">
                                {{-- Al cambiar el desplegable, el formulario se envía solo --}}
                                <form method="POST" action="{{ route('temario.update', $tema) }}">
                                    @csrf
                                    @method('PUT')
                                    <select name="estado" class="form-select form-select-sm border-2 {{ $borde }}"
                                            onchange="this.form.submit()">
                                        <option value="pendiente" @selected($estado === 'pendiente')>Pendiente</option>
                                        <option value="en_estudio" @selected($estado === 'en_estudio')>En estudio</option>
                                        <option value="dominado" @selected($estado === 'dominado')>Dominado</option>
                                    </select>
                                </form>
                            </td>
                            <td class="text-end" style="width: 120px;">
                                {{-- Test rápido de 10 preguntas de este tema --}}
                                @if ($tema->preguntas_count > 0)
                                    <form method="POST" action="{{ route('tests.store') }}">
                                        @csrf
                                        <input type="hidden" name="tipo" value="tema">
                                        <input type="hidden" name="tema_id" value="{{ $tema->id }}">
                                        <input type="hidden" name="num_preguntas" value="10">
                                        <button type="submit" class="btn btn-sm btn-outline-dark">Hacer test</button>
                                    </form>
                                @else
                                    <span class="small text-muted">Sin preguntas</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td class="text-center text-muted py-3">No hay temas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endforeach
@endsection