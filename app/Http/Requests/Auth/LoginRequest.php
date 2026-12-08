<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\FormularioRequest;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormularioRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'correo' => ['required', 'string', 'email:rfc', 'max:190'],
            'clave' => ['required', 'string', 'min:8', 'max:72'],
            'recordarme' => ['sometimes', 'boolean'],
            'redirect' => ['sometimes', 'nullable', 'string', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'correo.required' => 'Escribe tu correo electrónico para iniciar sesión.',
            'correo.email' => 'El correo electrónico no tiene un formato válido.',
            'clave.required' => 'Escribe tu contraseña.',
            'clave.min' => 'La contraseña debe tener al menos 8 caracteres.',
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'correo' => 'correo electrónico',
            'clave' => 'contraseña',
            'recordarme' => 'recordarme',
        ];
    }

    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $segundos = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'correo' => "Demasiados intentos fallidos. Vuelve a intentarlo en {$segundos} segundos.",
        ]);
    }

    public function hit(): void
    {
        RateLimiter::hit($this->throttleKey(), 300);
    }

    public function clearRateLimiter(): void
    {
        RateLimiter::clear($this->throttleKey());
    }

    public function throttleKey(): string
    {
        return Str::transliterate(
            Str::lower((string) $this->input('correo')).'|'.$this->ip()
        );
    }
}
