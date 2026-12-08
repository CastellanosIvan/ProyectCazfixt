<?php

use App\Enums\Rol;
use App\Models\Usuario;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $personal = Usuario::query()
            ->whereIn('rol', [Rol::Empleado->value, Rol::Administrador->value])
            ->orderByRaw("CASE WHEN rol = 'empleado' THEN 0 ELSE 1 END")
            ->orderBy('id')
            ->get(['id']);

        if ($personal->isEmpty()) {
            return;
        }

        $productos = DB::table('productos')
            ->join('usuarios', 'usuarios.id', '=', 'productos.usuario_id')
            ->where('usuarios.rol', Rol::Cliente->value)
            ->orderBy('productos.id')
            ->pluck('productos.id');

        foreach ($productos as $indice => $productoId) {
            $nuevoVendedor = $personal[$indice % $personal->count()]->id;

            DB::table('productos')
                ->where('id', $productoId)
                ->update([
                    'usuario_id' => $nuevoVendedor,
                    'updated_at' => now(),
                ]);

            DB::table('ventas')
                ->where('producto_id', $productoId)
                ->update([
                    'vendedor_id' => $nuevoVendedor,
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        // No se revierte: los productos de clientes dejaron de ser válidos
        // como publicaciones desde el cambio de permisos del sistema.
    }
};
