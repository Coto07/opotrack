@extends('layouts.app')

@section('titulo', 'Test · OpoTrack')

@section('contenido')
<div class="mx-auto" style="max-width: 780px;">

    {{-- Barra fija arriba con el reloj y las respondidas --}}
    <div class="card shadow-sm mb-3 sticky-top" style="top: 8px;">
        <div class="card-body py-2 d-flex justify-content-between align-items-center">
            <div>
                <div class="fw-semibold">Tema {{ $test->tema->numero }}: {{ $test->tema->titulo }}</div>
                <small class="text-muted">
                    Respondidas: <span id="respondidas">0</span> de {{ $preguntas->count() }}
                </small>
            </div>
            <div class="fs-4 fw-bold font-monospace" id="reloj">--:--</div>
        </div>
    </div>

    <div id="error-envio" class="alert alert-danger d-none"></div>

    <form id="form-test" method="POST" action="{{ route('tests.corregir', $test) }}" data-restantes="{{ $restantes }}">
        @csrf

        @foreach ($preguntas as $pregunta)
            <div class="card mb-3">
                <div class="card-body">
                    <p class="fw-semibold mb-3">{{ $loop->iteration }}. {{ $pregunta->enunciado }}</p>

                    @foreach ($pregunta->opciones as $opcion)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio"
                                   name="respuestas[{{ $pregunta->id }}]"
                                   id="op{{ $opcion->id }}" value="{{ $opcion->id }}">
                            <label class="form-check-label" for="op{{ $opcion->id }}">
                                {{ chr(65 + $loop->index) }}) {{ $opcion->texto }}
                            </label>
                        </div>
                    @endforeach

                    {{-- "No lo sé": deja la pregunta en blanco (no resta) --}}
                    <div class="form-check">
                        <input class="form-check-input" type="radio"
                               name="respuestas[{{ $pregunta->id }}]"
                               id="blanco{{ $pregunta->id }}" value="" checked>
                        <label class="form-check-label text-muted" for="blanco{{ $pregunta->id }}">No lo sé</label>
                    </div>
                </div>
            </div>
        @endforeach

        <button type="submit" id="boton-corregir" class="btn btn-dark w-100 mb-4">Terminar y corregir</button>
    </form>
</div>

{{-- Ventana con el resultado (se rellena con JavaScript) --}}
<div class="modal fade" id="modal-resultado" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center">
            <div class="modal-body p-4">
                <p class="text-muted mb-1" id="res-titulo">Test corregido</p>
                <p class="display-4 fw-bold mb-2" id="res-nota"></p>
                <div class="d-flex justify-content-center gap-4 mb-3">
                    <span class="text-success">✔ <span id="res-aciertos"></span></span>
                    <span class="text-danger">✘ <span id="res-fallos"></span></span>
                    <span class="text-muted">— <span id="res-blanco"></span></span>
                </div>
                <a href="#" id="res-enlace" class="btn btn-dark">Ver corrección</a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form-test');
    const reloj = document.getElementById('reloj');
    const boton = document.getElementById('boton-corregir');
    const cajaError = document.getElementById('error-envio');
    const respondidas = document.getElementById('respondidas');

    let restantes = parseInt(form.dataset.restantes, 10);
    let enviado = false;
    let intervalo = null;

    // ----- Contador de respondidas -----
    function contarRespondidas() {
        const marcadas = form.querySelectorAll('input[type=radio]:checked');
        respondidas.textContent = [...marcadas].filter(r => r.value !== '').length;
    }
    form.addEventListener('change', contarRespondidas);

    // ----- Reloj -----
    function pintarReloj() {
        const min = Math.floor(restantes / 60);
        const seg = restantes % 60;
        reloj.textContent = String(min).padStart(2, '0') + ':' + String(seg).padStart(2, '0');
        reloj.classList.toggle('text-danger', restantes <= 60); // en rojo el último minuto
    }

    // ----- Envío por AJAX -----
    async function enviar() {
        if (enviado) return;
        enviado = true;
        clearInterval(intervalo);
        boton.disabled = true;
        boton.textContent = 'Corrigiendo...';
        cajaError.classList.add('d-none');

        try {
            const respuesta = await fetch(form.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(form), // incluye el token CSRF y las respuestas
            });
            const datos = await respuesta.json();

            // Si ya estaba corregido, se va directamente al resultado
            if (respuesta.status === 409) {
                window.location.href = datos.url;
                return;
            }
            if (!respuesta.ok) {
                throw new Error(datos.mensaje || datos.message || 'No se ha podido corregir el test.');
            }

            mostrarResultado(datos);
        } catch (error) {
            enviado = false;
            boton.disabled = false;
            boton.textContent = 'Terminar y corregir';
            cajaError.textContent = error.message;
            cajaError.classList.remove('d-none');
        }
    }

    // ----- Ventana con la nota -----
    function mostrarResultado(datos) {
        // textContent (y no innerHTML) para no meter HTML desde la respuesta
        const nota = document.getElementById('res-nota');
        nota.textContent = datos.nota;
        nota.classList.add(datos.aprobado ? 'text-success' : 'text-danger');
        document.getElementById('res-aciertos').textContent = datos.aciertos + (datos.aciertos === 1 ? ' acierto' : ' aciertos');
        document.getElementById('res-fallos').textContent = datos.fallos + (datos.fallos === 1 ? ' fallo' : ' fallos');
        document.getElementById('res-blanco').textContent = datos.en_blanco + ' en blanco';
        document.getElementById('res-enlace').href = datos.url;

        form.querySelectorAll('input').forEach(i => i.disabled = true);
        new bootstrap.Modal(document.getElementById('modal-resultado')).show();
    }

    // ----- Botón "Terminar y corregir" -----
    form.addEventListener('submit', (e) => {
        e.preventDefault(); // no se envía de la forma normal, lo hace fetch()
        if (confirm('¿Seguro que quieres terminar el test?')) {
            enviar();
        }
    });

    // ----- Arranque -----
    pintarReloj();
    if (restantes <= 0) {
        enviar(); // si el tiempo ya se acabó (por ejemplo, al volver a la página)
    } else {
        intervalo = setInterval(() => {
            restantes--;
            pintarReloj();
            if (restantes <= 0) {
                enviar(); // se acabó el tiempo: se envía solo
            }
        }, 1000);
    }
});
</script>
@endsection