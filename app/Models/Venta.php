<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Venta extends Model
{
    /** @use HasFactory<\Database\Factories\VentaFactory> */
    use HasFactory;

    protected $table = 'ventas';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'producto_id',
        'vendedor_id',
        'cliente_id',
        'cantidad',
        'precio_unitario',
        'total',
        'fecha',
        'comprobante_path',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'cantidad' => 'integer',
            'precio_unitario' => 'decimal:2',
            'total' => 'decimal:2',
            'fecha' => 'datetime',
        ];
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'vendedor_id');
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'cliente_id');
    }

    public function getFolioAttribute(): string
    {
        return 'VTA-'.str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }

    public function scopeEntreFechas(Builder $query, mixed $desde, mixed $hasta): Builder
    {
        return $query->whereBetween('fecha', [$desde, $hasta]);
    }
}
