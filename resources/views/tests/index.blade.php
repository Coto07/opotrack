@extends('layouts.app')

@section('titulo', 'Historial · OpoTrack')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Historial de test</h1>
    <a href="{{ route('tests.create') }}" class="btn btn-dark">Hacer test</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Fecha</th>
                    <th>Test</th>
                    <th class="text-center">Preguntas</th>
                    <th class="text-center">Aciertos / Fallos / Blanco</th>
                    <th class="text-center">Tiempo</th>
                    <th class="text-center">Nota</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tests as $test)
                    <tr>
                        <td class="text-nowrap">{{ $test->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $test->titulo() }}</td>
                        <td class="text-center">{{ $test->preguntas_count }}</td>
                        <td class="text-center">
                            @if ($test->nota !== null)
                                <span class="text-success">{{ $test->aciertos }}</span> /
                                <span class="text-danger">{{ $test->fallos }}</span> /
                                <span class="text-muted">{{ $test->en_blanco }}</span>
                            @else
                                —
                            @endif
                        </td>
                        <td class="text-center">{{ $test->tiempo_segundos !== null ? gmdate('i:s', $test->tiempo_segundos) : '—' }}</td>
                        <td class="text-center">
                            @if ($test->nota === null)
                                <span class="badge text-bg-warning">Sin terminar</span>
                            @else
                                <span class="fw-bold {{ $test->nota >= 5 ? 'text-success' : 'text-danger' }}">
                                    {{ number_format($test->nota, 2, ',', '.') }}
                                </span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('tests.show', $test) }}" class="btn btn-sm btn-outline-dark">
                                {{ $test->nota === null ? 'Continuar' : 'Ver' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Todavía no has hecho ningún test.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $tests->links() }}
</div>
@endsection