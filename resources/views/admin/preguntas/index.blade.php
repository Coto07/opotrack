@extends('layouts.app')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Preguntas</h1>
    <a href="{{ route('admin.preguntas.create', ['tema_id' => $temaId]) }}" class="btn btn-primary">+ Nueva pregunta</a>
</div>

{{-- Filtro por tema: al cambiar el desplegable se envía solo --}}
<form method="GET" action="{{ route('admin.preguntas.index') }}" class="mb-3" style="max-width: 420px;">
    <select name="tema_id" class="form-select" onchange="this.form.submit()">
        <option value="">Todos los temas</option>
        @foreach ($temas as $tema)
            <option value="{{ $tema->id }}" @selected($temaId == $tema->id)>
                {{ $tema->tipo === 'general' ? 'General' : 'Específico' }} · Tema {{ $tema->numero }}: {{ $tema->titulo }}
            </option>
        @endforeach
    </select>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Enunciado</th>
                    <th>Tema</th>
                    <th>Respuesta correcta</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($preguntas as $pregunta)
                    <tr>
                        <td>{{ \Illuminate\Support\Str::limit($pregunta->enunciado, 80) }}</td>
                        <td class="text-nowrap">
                            @if ($pregunta->tema->tipo === 'general')
                                <span class="badge text-bg-primary">G</span>
                            @else
                                <span class="badge text-bg-success">E</span>
                            @endif
                            Tema {{ $pregunta->tema->numero }}
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($pregunta->opcionCorrecta?->texto, 40) }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.preguntas.edit', $pregunta) }}" class="btn btn-sm btn-outline-primary">Editar</a>

                            <form action="{{ route('admin.preguntas.destroy', $pregunta) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Seguro que quieres eliminar esta pregunta?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">No hay preguntas todavía.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $preguntas->links() }}
</div>
@endsection