<?php

namespace App\Policies;

use App\Enums\Rol;
use App\Models\Usuario;

class UsuarioPolicy
{
    public function viewAny(Usuario $usuario): bool
    {
        return in_array($usuario->rol, [Rol::Administrador, Rol::Empleado], true);
    }

    public function view(Usuario $usuario, Usuario $modelo): bool
    {
        if ($usuario->id === $modelo->id) {
            return true;
        }

        if ($usuario->rol === Rol::Administrador) {
            return true;
        }

        return $usuario->rol === Rol::Empleado && $modelo->rol === Rol::Cliente;
    }

    public function create(Usuario $usuario): bool
    {
        return $usuario->rol === Rol::Administrador;
    }

    public function update(Usuario $usuario, Usuario $modelo): bool
    {
        if ($usuario->rol === Rol::Administrador) {
            return true;
        }

        return $usuario->rol === Rol::Empleado && $modelo->rol === Rol::Cliente;
    }

    public function delete(Usuario $usuario, Usuario $modelo): bool
    {
        if ($usuario->rol !== Rol::Administrador) {
            return false;
        }

        if ($usuario->id === $modelo->id) {
            return false;
        }

        // Nunca dejar el sistema sin administradores.
        if ($modelo->rol === Rol::Administrador && Usuario::where('rol', Rol::Administrador)->count() <= 1) {
            return false;
        }

        return true;
    }
}
