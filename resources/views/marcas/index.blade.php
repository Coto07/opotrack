@extends('layouts.app')

@section('titulo', 'Pruebas físicas · OpoTrack')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Pruebas físicas</h1>
    <div class="text-end">
        <div class="small text-muted">Nota física (media de tus últimas marcas)</div>
        <div class="fs-4 fw-bold">
            {{ $notaFisica !== null ? number_format($notaFisica, 2, ',', '.') : '—' }}
        </div>
    </div>
</div>

{{-- Registrar una marca --}}
<div class="card mb-4">
    <div class="card-body">
        <h2 class="h6 mb-3">Registrar una marca</h2>
        <form method="POST" action="{{ route('marcas.store') }}" class="row g-2 align-items-start">
            @csrf
            <div class="col-md-4">
                <select name="prueba_fisica_id" id="prueba" class="form-select @error('prueba_fisica_id') is-invalid @enderror">
                    <option value="">-- Prueba --</option>
                    @foreach ($pruebas as $prueba)
                        <option value="{{ $prueba->id }}" data-unidad="{{ $prueba->unidad }}"
                                @selected(old('prueba_fisica_id') == $prueba->id)>{{ $prueba->nombre }}</option>
                    @endforeach
                </select>
                @error('prueba_fisica_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <input type="text" name="valor" id="valor" placeholder="Marca"
                       class="form-control @error('valor') is-invalid @enderror" value="{{ old('valor') }}">
                <div class="form-text" id="ayuda-valor">Elige primero la prueba.</div>
                @error('valor') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <input type="date" name="fecha" max="{{ now()->toDateString() }}"
                       class="form-control @error('fecha') is-invalid @enderror"
                       value="{{ old('fecha', now()->toDateString()) }}">
                @error('fecha') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100">Guardar</button>
            </div>
        </form>
                @if (auth()->user()->sexo)
            <p class="small text-muted mb-0 mt-2">
                Los puntos se calculan con el baremo de {{ auth()->user()->sexo === 'mujer' ? 'mujeres' : 'hombres' }}.
            </p>
        @endif
    </div>
</div>

{{-- Una tarjeta por prueba con su última marca, la mejor y la gráfica --}}
<div class="row g-3 mb-4">
    @foreach ($resumen as $fila)
        @php $prueba = $fila['prueba']; @endphp
        <div class="col-md-6 col-xl-4">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h6">{{ $prueba->nombre }}</h2>
                    @if ($fila['ultima'])
                        <div class="d-flex justify-content-between small mb-2">
                            <span>
                                Última: <strong>{{ $prueba->formatearMarca($fila['ultima']->valor) }}</strong>
                                @if ($fila['ultima']->puntuacion !== null)
                                    <span class="badge {{ $fila['ultima']->puntuacion >= 5 ? 'text-bg-success' : 'text-bg-danger' }}">
                                        {{ $fila['ultima']->puntuacion + 0 }} pts
                                    </span>
                                @endif
                            </span>
                            <span>Mejor: <strong>{{ $prueba->formatearMarca($fila['mejor']->valor) }}</strong></span>
                        </div>
                        <canvas id="grafica-{{ $prueba->id }}" height="160"></canvas>
                    @else
                        <p class="text-muted small mb-0">Todavía no has registrado ninguna marca.</p>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>

{{-- Todas las marcas --}}
<div class="card">
    <div class="card-header fw-semibold">Todas tus marcas</div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Fecha</th>
                    <th>Prueba</th>
                    <th>Marca</th>
                    <th class="text-center">Puntos</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($historial as $marca)
                    <tr>
                        <td>{{ $marca->fecha->format('d/m/Y') }}</td>
                        <td>{{ $marca->pruebaFisica->nombre }}</td>
                        <td>{{ $marca->pruebaFisica->formatearMarca($marca->valor) }}</td>
                        <td class="text-center">{{ $marca->puntuacion !== null ? $marca->puntuacion + 0 : '—' }}</td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('marcas.destroy', $marca) }}"
                                onsubmit="return confirm('¿Eliminar esta marca?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Todavía no has registrado ninguna marca.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $historial->links() }}
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Texto de ayuda según la unidad de la prueba elegida
    const selectPrueba = document.getElementById('prueba');
    const ayuda = document.getElementById('ayuda-valor');
    const textos = {
        segundos: 'En segundos (8.5) o en minutos:segundos (2:50).',
        metros: 'En metros (2.20).',
        repeticiones: 'Número de repeticiones.',
    };
    function actualizarAyuda() {
        const opcion = selectPrueba.selectedOptions[0];
        ayuda.textContent = textos[opcion.dataset.unidad] || 'Elige primero la prueba.';
    }
    selectPrueba.addEventListener('change', actualizarAyuda);
    actualizarAyuda();

    // Una gráfica por prueba con la evolución de los puntos
    const graficas = {{ Js::from($graficas) }};
    for (const [id, datos] of Object.entries(graficas)) {
        const lienzo = document.getElementById('grafica-' + id);
        if (!lienzo) continue;

        new Chart(lienzo, {
            type: 'line',
            data: {
                labels: datos.etiquetas,
                datasets: [{ data: datos.puntos, borderColor: '#212529', tension: 0.3, pointRadius: 4, clip: false }],
            },
            options: {
                scales: { y: { min: 0, max: 10 } },
                plugins: {
                    legend: { display: false },
                    // Al pasar el ratón sale la marca real y sus puntos
                    tooltip: { callbacks: { label: (ctx) => datos.marcas[ctx.dataIndex] + ' → ' + ctx.parsed.y + ' puntos' } },
                },
            },
        });
    }
});
</script>
@endsection