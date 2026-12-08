<?php

namespace App\Policies;

use App\Enums\Rol;
use App\Models\Usuario;
use App\Models\Venta;

class VentaPolicy
{
    public function viewAny(Usuario $usuario): bool
    {
        // Todos pueden entrar al listado; el alcance de los registros se
        // limita en la consulta según la habilidad "ver-todas-las-ventas".
        return true;
    }

    public function view(Usuario $usuario, Venta $venta): bool
    {
        if (in_array($usuario->rol, [Rol::Administrador, Rol::Empleado], true)) {
            return true;
        }

        return $venta->cliente_id === $usuario->id;
    }

    public function create(Usuario $usuario): bool
    {
        // También autoriza la compra directa de un cliente; el registro de
        // ventas a terceros se protege con la habilidad vender-a-terceros.
        return true;
    }

    /**
     * Las ventas son registros contables: no se editan ni se eliminan.
     */
    public function delete(Usuario $usuario, Venta $venta): bool
    {
        return false;
    }
}
