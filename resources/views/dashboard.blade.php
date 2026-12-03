@extends('layouts.app')

@section('titulo', 'Mi progreso · OpoTrack')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Hola, {{ auth()->user()->name }}</h1>
    <a href="{{ route('tests.create') }}" class="btn btn-dark">Hacer test</a>
</div>

{{-- Resumen --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card h-100 text-center"><div class="card-body">
            <div class="text-muted small">Test hechos</div>
            <div class="fs-3 fw-bold">{{ $resumen['tests'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100 text-center"><div class="card-body">
            <div class="text-muted small">Nota media</div>
            <div class="fs-3 fw-bold">{{ $resumen['media'] !== null ? number_format($resumen['media'], 2, ',', '.') : '—' }}</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100 text-center"><div class="card-body">
            <div class="text-muted small">Mejor nota</div>
            <div class="fs-3 fw-bold">{{ $resumen['mejor'] !== null ? number_format($resumen['mejor'], 2, ',', '.') : '—' }}</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100 text-center"><div class="card-body">
            <div class="text-muted small">Fallos por repasar</div>
            <div class="fs-3 fw-bold">{{ $resumen['pendientes'] }}</div>
        </div></div>
    </div>
</div>

{{-- Progreso del temario --}}
<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-2">
            <span class="fw-semibold">Progreso del temario</span>
            <a href="{{ route('temario.index') }}" class="small">Ver temario</a>
        </div>
        <div class="progress" style="height: 20px;" role="progressbar"
             aria-valuenow="{{ $temario['porcentaje'] }}" aria-valuemin="0" aria-valuemax="100">
            <div class="progress-bar bg-success" style="width: {{ $temario['porcentaje'] }}%">{{ $temario['porcentaje'] }} %</div>
        </div>
        <div class="small text-muted mt-2">
            {{ $temario['dominados'] }} de {{ $temario['total'] }} temas dominados · {{ $temario['en_estudio'] }} en estudio
        </div>
    </div>
</div>

{{-- Lo que toca estudiar hoy según el calendario --}}
<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-2">
            <span class="fw-semibold">Hoy toca estudiar</span>
            <a href="{{ route('calendario.index') }}" class="small">Ver calendario</a>
        </div>
        @forelse ($hoy as $sesion)
            <div class="small {{ $sesion->completada ? 'text-decoration-line-through text-muted' : '' }}">
                {{ $sesion->completada ? '✔' : '○' }}
                Tema {{ $sesion->tema->numero }} ({{ $sesion->tema->tipo === 'general' ? 'G' : 'E' }}): {{ $sesion->tema->titulo }}
            </div>
        @empty
            <div class="small text-muted">No tienes nada planificado para hoy.</div>
        @endforelse
    </div>
</div>

@if ($resumen['tests'] === 0)
    <div class="card"><div class="card-body text-center text-muted py-5">
        Todavía no has terminado ningún test. Cuando hagas alguno, aquí verás tu evolución.
    </div></div>
@else
    {{-- Gráficas --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card h-100"><div class="card-body">
                <h2 class="h6">Evolución de la nota (últimos 15 test)</h2>
                <canvas id="grafica-evolucion" height="220"></canvas>
            </div></div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100"><div class="card-body">
                <h2 class="h6">% de aciertos por tema</h2>
                <canvas id="grafica-temas" height="220"></canvas>
                <p class="small text-muted mb-0 mt-2">G = temario general · E = temario específico</p>
            </div></div>
        </div>
    </div>
@endif

{{-- Últimos test --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Últimos test</span>
        <a href="{{ route('tests.index') }}" class="small">Ver historial completo</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <tbody>
                @forelse ($recientes as $test)
                    <tr>
                        <td class="text-muted small text-nowrap">{{ $test->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $test->titulo() }}</td>
                        <td class="text-end">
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
                    <tr><td class="text-center text-muted py-3">No hay test todavía.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Datos que vienen del controlador (json los escapa para que no se pueda colar código)
    const evolucion = @json($evolucion);
    const porTema = @json($porTema);

    const lienzoEvolucion = document.getElementById('grafica-evolucion');
    if (lienzoEvolucion) {
        new Chart(lienzoEvolucion, {
            type: 'line',
            data: {
                labels: evolucion.etiquetas,
                datasets: [{ label: 'Nota', data: evolucion.notas, borderColor: '#212529', tension: 0.3, pointRadius: 5, clip: false }],
            },
            options: {
                scales: { y: { min: 0, max: 10 } },
                plugins: { legend: { display: false } },
            },
        });
    }

    const lienzoTemas = document.getElementById('grafica-temas');
    if (lienzoTemas) {
        new Chart(lienzoTemas, {
            type: 'bar',
            data: {
                labels: porTema.map(t => t.etiqueta),
                datasets: [{
                    label: '% de aciertos',
                    data: porTema.map(t => t.porcentaje),
                    // Verde si llega al 50 %, rojo si no
                    backgroundColor: porTema.map(t => t.porcentaje >= 50 ? '#198754' : '#dc3545'),
                    maxBarThickness: 60, 
                }],
            },
            options: {
                scales: { y: { min: 0, max: 100 } },
                plugins: {
                    legend: { display: false },
                    // Al pasar el ratón por una barra sale el título completo del tema
                    tooltip: { callbacks: { title: (items) => porTema[items[0].dataIndex].titulo } },
                },
            },
        });
    }
});
</script>
@endsection