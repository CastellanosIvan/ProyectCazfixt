@extends('layouts.app')

@section('titulo', 'Usuarios')

@section('contenido')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <span class="eyebrow">Gestión</span>
            <h1 class="titulo-seccion h2 mt-2 mb-1">Usuarios</h1>
            <p class="texto-muted mb-0">
                @can('gestionar-usuarios')
                    Administra clientes, empleados y administradores del sistema.
                @else
                    Consulta y edita los datos de los clientes de CazFixt.
                @endcan
            </p>
        </div>
        @can('create', App\Models\Usuario::class)
            <a class="btn btn-cf" href="{{ route('usuarios.create') }}">
                <i class="bi bi-person-plus me-1"></i> Nuevo usuario
            </a>
        @endcan
    </div>

    <div class="card p-3 mb-4">
        <form method="GET" action="{{ route('usuarios.index') }}" class="row g-2 align-items-end">
            <div class="col-md">
                <label for="q" class="form-label">Buscar</label>
                <input type="search" id="q" name="q" value="{{ $filtros['q'] ?? '' }}" class="form-control"
                       placeholder="Nombre, apellidos o correo">
            </div>
            @can('gestionar-usuarios')
                <div class="col-md-3">
                    <label for="rol" class="form-label">Rol</label>
                    <select id="rol" name="rol" class="form-select">
                        <option value="">Todos</option>
                        @foreach (\App\Enums\Rol::opciones() as $valor => $etiqueta)
                            <option value="{{ $valor }}" @selected(($filtros['rol'] ?? '') === $valor)>{{ $etiqueta }}</option>
                        @endforeach
                    </select>
                </div>
            @endcan
            <div class="col-md-auto d-flex gap-2">
                <button class="btn btn-cf" type="submit">Buscar</button>
                <a class="btn btn-outline-cf" href="{{ route('usuarios.index') }}">Limpiar</a>
            </div>
        </form>
    </div>

    <div class="card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Rol</th>
                        <th class="text-center">Productos</th>
                        <th class="text-center">Compras</th>
                        <th>Registro</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($usuarios as $usuario)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar">{{ $usuario->iniciales }}</span>
                                    <div class="min-w-0">
                                        <div class="fw-semibold text-white">{{ $usuario->nombre_completo }}</div>
                                        <div class="small texto-muted texto-ajustado">{{ $usuario->correo }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="{{ $usuario->rol->claseInsignia() }}">{{ $usuario->rol->etiqueta() }}</span></td>
                            <td class="text-center">{{ $usuario->productos_count }}</td>
                            <td class="text-center">{{ $usuario->compras_count }}</td>
                            <td class="texto-muted small">{{ $usuario->created_at->format('d/m/Y') }}</td>
                            <td class="text-end">
                                @can('update', $usuario)
                                    <a class="btn btn-sm btn-outline-cf" href="{{ route('usuarios.edit', $usuario) }}">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                @endcan
                                @can('delete', $usuario)
                                    <form method="POST" action="{{ route('usuarios.destroy', $usuario) }}" class="d-inline"
                                          onsubmit="return confirm('¿Eliminar la cuenta de {{ $usuario->nombre_completo }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger-soft" type="submit"><i class="bi bi-trash"></i></button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="bi bi-people"></i>
                                    <p class="mb-2">No hay usuarios que coincidan con los filtros.</p>
                                    <a class="btn btn-outline-cf btn-sm" href="{{ route('usuarios.index') }}">Limpiar filtros</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $usuarios->links() }}</div>
@endsection
