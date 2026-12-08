<?php

namespace App\Policies;

use App\Enums\Rol;
use App\Models\Producto;
use App\Models\Usuario;

class ProductoPolicy
{
    public function viewAny(?Usuario $usuario = null): bool
    {
        return true;
    }

    public function view(?Usuario $usuario = null, ?Producto $producto = null): bool
    {
        return true;
    }

    public function create(Usuario $usuario): bool
    {
        return in_array($usuario->rol, [Rol::Administrador, Rol::Empleado], true);
    }

    public function update(Usuario $usuario, Producto $producto): bool
    {
        return $usuario->rol === Rol::Administrador
            || ($usuario->rol === Rol::Empleado && $producto->usuario_id === $usuario->id);
    }

    public function delete(Usuario $usuario, Producto $producto): bool
    {
        return $usuario->rol === Rol::Administrador
            || ($usuario->rol === Rol::Empleado && $producto->usuario_id === $usuario->id);
    }
}
