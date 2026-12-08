<?php

namespace App\Providers;

use App\Enums\Rol;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;
use App\Policies\CategoriaPolicy;
use App\Policies\ProductoPolicy;
use App\Policies\UsuarioPolicy;
use App\Policies\VentaPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Policies de los recursos del dominio.
        Gate::policy(Usuario::class, UsuarioPolicy::class);
        Gate::policy(Producto::class, ProductoPolicy::class);
        Gate::policy(Categoria::class, CategoriaPolicy::class);
        Gate::policy(Venta::class, VentaPolicy::class);

        // Habilidades transversales basadas en permisos; las vistas y los
        // controladores las consultan con @can / authorize, nunca con un "if"
        // comparando el rol.
        Gate::define('gestionar-usuarios', fn (Usuario $usuario): bool => $usuario->rol === Rol::Administrador);

        Gate::define('ver-bitacoras', fn (Usuario $usuario): bool => $usuario->rol === Rol::Administrador);

        Gate::define('ver-panel-administracion', fn (Usuario $usuario): bool => $usuario->rol === Rol::Administrador);

        Gate::define('ver-panel-gerencia', fn (Usuario $usuario): bool => in_array($usuario->rol, [Rol::Administrador, Rol::Empleado], true));

        Gate::define('vender-a-terceros', fn (Usuario $usuario): bool => in_array($usuario->rol, [Rol::Administrador, Rol::Empleado], true));

        Gate::define('ver-todas-las-ventas', fn (Usuario $usuario): bool => in_array($usuario->rol, [Rol::Administrador, Rol::Empleado], true));
    }
}
