<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class CodigoOtp extends Model
{
    protected $table = 'codigos_otp';

    protected $fillable = [
        'usuario_id',
        'codigo',
        'expira_en',
        'intentos',
        'usado_en',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'expira_en' => 'datetime',
            'usado_en' => 'datetime',
            'intentos' => 'integer',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function estaVigente(): bool
    {
        return $this->usado_en === null && $this->expira_en->isFuture() && $this->intentos < 5;
    }
}
