<?php

namespace App\Policies;

use App\Enums\Rol;
use App\Models\Categoria;
use App\Models\Usuario;

class CategoriaPolicy
{
    public function viewAny(?Usuario $usuario = null): bool
    {
        return true;
    }

    public function view(?Usuario $usuario = null, ?Categoria $categoria = null): bool
    {
        return true;
    }

    public function create(Usuario $usuario): bool
    {
        return in_array($usuario->rol, [Rol::Administrador, Rol::Empleado], true);
    }

    public function update(Usuario $usuario, Categoria $categoria): bool
    {
        return in_array($usuario->rol, [Rol::Administrador, Rol::Empleado], true);
    }

    public function delete(Usuario $usuario, Categoria $categoria): bool
    {
        return $usuario->rol === Rol::Administrador;
    }
}
