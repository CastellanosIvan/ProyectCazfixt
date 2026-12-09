<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Facades\Storage;

class Producto extends Model
{
    /** @use HasFactory<\Database\Factories\ProductoFactory> */
    use HasFactory;

    protected $table = 'productos';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'usuario_id',
        'nombre',
        'descripcion',
        'precio',
        'existencia',
        'imagen',
        'activo',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'existencia' => 'integer',
            'activo' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relaciones Eloquent
    |--------------------------------------------------------------------------
    */

    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function categorias(): BelongsToMany
    {
        return $this->belongsToMany(Categoria::class, 'categoria_producto')
            ->withTimestamps();
    }

    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class, 'producto_id');
    }

    public function resenas(): HasMany
    {
        return $this->hasMany(Resena::class, 'producto_id');
    }

    public function imagenes(): HasMany
    {
        return $this->hasMany(ProductoImagen::class, 'producto_id')->orderBy('orden')->orderBy('id');
    }

    /**
     * hasManyThrough: compradores que han adquirido este producto.
     */
    public function compradores(): HasManyThrough
    {
        return $this->hasManyThrough(
            Usuario::class,
            Venta::class,
            'producto_id',
            'id',
            'id',
            'cliente_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Atributos calculados
    |--------------------------------------------------------------------------
    */

    public function getImagenUrlAttribute(): ?string
    {
        $ruta = $this->relationLoaded('imagenes')
            ? $this->imagenes->first()?->ruta
            : ($this->imagen ?: $this->imagenes()->value('ruta'));

        return $ruta ? Storage::disk('public')->url($ruta) : null;
    }

    public function getImagenesUrlsAttribute(): array
    {
        $rutas = $this->relationLoaded('imagenes')
            ? $this->imagenes->pluck('ruta')->all()
            : $this->imagenes()->pluck('ruta')->all();

        if ($rutas === [] && $this->imagen) {
            $rutas = [$this->imagen];
        }

        return array_map(fn (string $ruta): string => Storage::disk('public')->url($ruta), $rutas);
    }

    public function getSkuAttribute(): string
    {
        return 'CFX-'.str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    public function getEstaDisponibleAttribute(): bool
    {
        return $this->activo && $this->existencia > 0;
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('activo', true);
    }

    public function scopeDisponibles(Builder $query): Builder
    {
        return $query->where('activo', true)->where('existencia', '>', 0);
    }

    public function scopeBuscar(Builder $query, ?string $termino): Builder
    {
        $termino = trim((string) $termino);

        if ($termino === '') {
            return $query;
        }

        $comodin = '%'.$termino.'%';

        return $query->where(function (Builder $sub) use ($comodin): void {
            $sub->where('nombre', 'like', $comodin)
                ->orWhere('descripcion', 'like', $comodin);
        });
    }

    public function scopeDeCategoria(Builder $query, ?int $categoriaId): Builder
    {
        if (! $categoriaId) {
            return $query;
        }

        return $query->whereHas('categorias', fn (Builder $sub) => $sub->whereKey($categoriaId));
    }
}
