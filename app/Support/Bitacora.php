<?php

namespace App\Support;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

/**
 * Bitácoras AAA (Autenticación, Autorización y Auditoría).
 *
 * Escribe en los canales definidos en config/logging.php y expone
 * utilidades de lectura para el visor exclusivo del Administrador.
 */
final class Bitacora
{
    /** @var list<string> */
    public const CANALES = ['autenticacion', 'productos', 'ventas', 'contacto'];

    /**
     * @param  array<string, mixed>  $contexto
     */
    public static function registrar(
        string $canal,
        string $mensaje,
        array $contexto = [],
        string $nivel = 'info'
    ): void {
        self::validarCanal($canal);

        $contexto = array_merge([
            'usuario_id' => Auth::id(),
            'ip' => request()->ip(),
        ], $contexto);

        $logger = Log::channel($canal);

        match ($nivel) {
            'warning' => $logger->warning($mensaje, $contexto),
            'error' => $logger->error($mensaje, $contexto),
            'critical' => $logger->critical($mensaje, $contexto),
            default => $logger->info($mensaje, $contexto),
        };
    }

    public static function ruta(string $canal): string
    {
        self::validarCanal($canal);

        return storage_path("logs/{$canal}.log");
    }

    /**
     * Devuelve las últimas líneas del canal, de la más reciente a la más antigua.
     *
     * @return array<int, string>
     */
    public static function leer(string $canal, int $limite = 300): array
    {
        $ruta = self::ruta($canal);

        if (! File::exists($ruta)) {
            return [];
        }

        $lineas = preg_split('/\r\n|\r|\n/', (string) File::get($ruta)) ?: [];

        $lineas = array_values(array_filter($lineas, fn (string $linea): bool => trim($linea) !== ''));

        return array_slice(array_reverse($lineas), 0, $limite);
    }

    public static function limpiar(string $canal): void
    {
        File::put(self::ruta($canal), '');
    }

    private static function validarCanal(string $canal): void
    {
        if (! in_array($canal, self::CANALES, true)) {
            throw new InvalidArgumentException("Canal de bitácora no permitido: {$canal}");
        }
    }
}
