<?php

namespace App\Enums;

/**
 * Los tres únicos roles del sistema CazFixt.
 *
 * Un Cliente puede comprar y consultar el catálogo; Empleado y Administrador
 * tienen paneles operativos y administrativos respectivamente.
 */
enum Rol: string
{
    case Administrador = 'administrador';
    case Empleado = 'empleado';
    case Cliente = 'cliente';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Administrador => 'Administrador',
            self::Empleado => 'Empleado',
            self::Cliente => 'Cliente',
        };
    }

    public function descripcion(): string
    {
        return match ($this) {
            self::Administrador => 'Control total del sistema, usuarios y bitácoras AAA.',
            self::Empleado => 'Operación comercial: clientes, ventas y tickets.',
            self::Cliente => 'Compra refacciones y consulta su historial de compras.',
        };
    }

    public function claseInsignia(): string
    {
        return match ($this) {
            self::Administrador => 'badge-rol badge-admin',
            self::Empleado => 'badge-rol badge-gerente',
            self::Cliente => 'badge-rol badge-cliente',
        };
    }

    /** @return array<string, string> */
    public static function opciones(): array
    {
        $opciones = [];

        foreach (self::cases() as $rol) {
            $opciones[$rol->value] = $rol->etiqueta();
        }

        return $opciones;
    }

    /** @return array<int, string> */
    public static function valores(): array
    {
        return array_column(self::cases(), 'value');
    }
}
