@extends('layouts.app')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Temas</h1>
    <a href="{{ route('admin.temas.create') }}" class="btn btn-primary">+ Nuevo tema</a>
</div>

{{-- Filtro por tipo --}}
<div class="btn-group mb-3">
    <a href="{{ route('admin.temas.index') }}"
       class="btn btn-outline-secondary {{ !$tipo ? 'active' : '' }}">Todos</a>
    <a href="{{ route('admin.temas.index', ['tipo' => 'general']) }}"
       class="btn btn-outline-secondary {{ $tipo === 'general' ? 'active' : '' }}">General</a>
    <a href="{{ route('admin.temas.index', ['tipo' => 'especifico']) }}"
       class="btn btn-outline-secondary {{ $tipo === 'especifico' ? 'active' : '' }}">Específico</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nº</th>
                    <th>Título</th>
                    <th>Tipo</th>
                    <th class="text-center">Preguntas</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($temas as $tema)
                    <tr>
                        <td>{{ $tema->numero }}</td>
                        <td>{{ $tema->titulo }}</td>
                        <td>
                            @if ($tema->tipo === 'general')
                                <span class="badge text-bg-primary">General</span>
                            @else
                                <span class="badge text-bg-success">Específico</span>
                            @endif
                        </td>
                        {{-- Nº de preguntas: al pulsarlo lleva a las preguntas de este tema --}}
                        <td class="text-center">
                            <a href="{{ route('admin.preguntas.index', ['tema_id' => $tema->id]) }}">{{ $tema->preguntas_count }}</a>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.temas.edit', $tema) }}" class="btn btn-sm btn-outline-primary">Editar</a>

                            <form action="{{ route('admin.temas.destroy', $tema) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Seguro que quieres eliminar este tema?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No hay temas todavía.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $temas->links() }}
</div>
@endsection