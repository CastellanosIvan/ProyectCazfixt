<?php

namespace App\Http\Controllers;

use App\Http\Requests\Usuarios\UsuarioIndexRequest;
use App\Http\Requests\Usuarios\UsuarioStoreRequest;
use App\Http\Requests\Usuarios\UsuarioUpdateRequest;
use App\Models\Usuario;
use App\Support\Bitacora;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(UsuarioIndexRequest $request): View
    {
        $this->authorize('viewAny', Usuario::class);

        $filtros = $request->validated();

        $usuarios = Usuario::visiblesPara($request->user())
            ->buscar($filtros['q'] ?? null)
            ->when($filtros['rol'] ?? null, fn ($query, string $rol) => $query->where('rol', $rol))
            ->withCount(['productos', 'compras'])
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        return view('usuarios.index', [
            'usuarios' => $usuarios,
            'filtros' => $filtros,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Usuario::class);

        return view('usuarios.create', ['usuario' => new Usuario]);
    }

    public function store(UsuarioStoreRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        $usuario = Usuario::create([
            'nombre' => $datos['nombre'],
            'apellidos' => $datos['apellidos'],
            'correo' => $datos['correo'],
            'telefono' => $datos['telefono'] ?? null,
            'rol' => $datos['rol'],
            'password' => $datos['clave'],
        ]);

        Bitacora::registrar('autenticacion', 'Usuario creado por administrador', [
            'usuario_id' => $usuario->id,
            'correo' => $usuario->correo,
            'rol' => $usuario->rol->value,
        ]);

        return redirect()
            ->route('usuarios.index')
            ->with('success', "El usuario {$usuario->nombre_completo} se creó con rol {$usuario->rol->etiqueta()}.");
    }

    public function edit(Usuario $usuario): View
    {
        $this->authorize('update', $usuario);

        return view('usuarios.edit', compact('usuario'));
    }

    public function update(UsuarioUpdateRequest $request, Usuario $usuario): RedirectResponse
    {
        $datos = $request->validated();

        $usuario->update([
            'nombre' => $datos['nombre'],
            'apellidos' => $datos['apellidos'],
            'correo' => $datos['correo'],
            'telefono' => $datos['telefono'] ?? null,
            'rol' => $datos['rol'],
        ]);

        if ($request->filled('clave')) {
            $usuario->update(['password' => $datos['clave']]);
        }

        Bitacora::registrar('autenticacion', 'Usuario actualizado', [
            'usuario_id' => $usuario->id,
            'correo' => $usuario->correo,
            'rol' => $usuario->rol->value,
            'password_restablecido' => $request->filled('clave'),
        ]);

        return redirect()
            ->route('usuarios.index')
            ->with('success', "El usuario {$usuario->nombre_completo} se actualizó correctamente.");
    }

    public function destroy(Usuario $usuario): RedirectResponse
    {
        $this->authorize('delete', $usuario);

        if ($usuario->compras()->exists() || $usuario->ventasRealizadas()->exists() || $usuario->productos()->exists()) {
            return back()->with('error', 'No se puede eliminar un usuario con productos o ventas asociadas. Desactiva su acceso cambiando el correo o conserva el historial.');
        }

        $nombre = $usuario->nombre_completo;

        $usuario->delete();

        Bitacora::registrar('autenticacion', 'Usuario eliminado', [
            'usuario_id' => $usuario->id,
            'nombre' => $nombre,
        ], 'warning');

        return redirect()
            ->route('usuarios.index')
            ->with('success', "El usuario {$nombre} se eliminó del sistema.");
    }
}
