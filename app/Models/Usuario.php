<?php

namespace App\Models;

use App\Enums\Rol;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Usuario extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UsuarioFactory> */
    use HasFactory, Notifiable;

    protected $table = 'usuarios';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nombre',
        'apellidos',
        'correo',
        'password',
        'rol',
        'telefono',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'rol' => Rol::class,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relaciones Eloquent
    |--------------------------------------------------------------------------
    */

    /** Productos publicados por este usuario cuando tiene permisos de vendedor. */
    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'usuario_id');
    }

    /** Compras realizadas por el usuario. */
    public function compras(): HasMany
    {
        return $this->hasMany(Venta::class, 'cliente_id');
    }

    public function resenas(): HasMany
    {
        return $this->hasMany(Resena::class, 'usuario_id');
    }

    /** Ventas en las que el usuario actuó como vendedor. */
    public function ventasRealizadas(): HasMany
    {
        return $this->hasMany(Venta::class, 'vendedor_id');
    }

    /**
     * Relación hasManyThrough: todas las ventas generadas por los productos
     * publicados por este vendedor.
     */
    public function ventasDeMisProductos(): HasManyThrough
    {
        return $this->hasManyThrough(
            Venta::class,
            Producto::class,
            'usuario_id',
            'producto_id',
            'id',
            'id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Atributos calculados
    |--------------------------------------------------------------------------
    */

    public function getNombreCompletoAttribute(): string
    {
        return trim($this->nombre.' '.$this->apellidos);
    }

    public function getInicialesAttribute(): string
    {
        return Str::upper(Str::substr($this->nombre, 0, 1).Str::substr($this->apellidos, 0, 1));
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes de consulta
    |--------------------------------------------------------------------------
    */

    public function scopeBuscar(Builder $query, ?string $termino): Builder
    {
        $termino = trim((string) $termino);

        if ($termino === '') {
            return $query;
        }

        $comodin = '%'.$termino.'%';

        return $query->where(function (Builder $sub) use ($comodin): void {
            $sub->where('nombre', 'like', $comodin)
                ->orWhere('apellidos', 'like', $comodin)
                ->orWhere('correo', 'like', $comodin);
        });
    }

    /**
     * Un empleado sólo administra clientes; el administrador ve a todos.
     */
    public function scopeVisiblesPara(Builder $query, self $usuario): Builder
    {
        if ($usuario->can('gestionar-usuarios')) {
            return $query;
        }

        return $query->where('rol', Rol::Cliente);
    }

    public function scopeClientes(Builder $query): Builder
    {
        return $query->where('rol', Rol::Cliente);
    }

}
