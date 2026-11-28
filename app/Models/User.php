<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password', 'role', 'negocio_id', 'estado', 'documento', 'direccion'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    public const MENSAJE_NEGOCIO_INACTIVO = 'Cuenta inactiva, contacta a soporte.';

    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    /**
     * ¿Este usuario puede entrar al panel de administración?
     */
    public function tieneAccesoAlPanel(): bool
    {
        return $this->motivoSinAcceso() === null;
    }

    /**
     * Por qué no puede entrar al panel (null = sí puede).
     */
    public function motivoSinAcceso(): ?string
    {
        if (! in_array($this->role, ['superadmin', 'administrador', 'vendedor', 'almacenero'], true)) {
            return 'Los clientes no tienen acceso al sistema.';
        }

        if (! ($this->estado ?? true)) {
            return 'Tu cuenta está desactivada. Comunícate con el administrador.';
        }

        // Los negocios empiezan inactivos: entran recién cuando el superadmin los activa.
        if ($this->negocio && ! $this->negocio->estado) {
            return self::MENSAJE_NEGOCIO_INACTIVO;
        }

        return null;
    }

    /**
     * Ruta a la que entra el usuario después de iniciar sesión, según su rol.
     * Los roles sin acceso al panel van a la página pública.
     */
    public function rutaInicio(): string
    {
        return match ($this->role) {
            'superadmin' => route('admin.negocios.index', absolute: false),
            'administrador', 'vendedor' => route('admin.vender.index', absolute: false),
            'almacenero' => route('admin.inventario.index', absolute: false),
            default => route('home', absolute: false),
        };
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'estado' => 'boolean',
        ];
    }

    public function negocio(): BelongsTo
    {
        return $this->belongsTo(Negocio::class);
    }

    public function tieneRol(string ...$roles): bool
    {
        return in_array($this->role, $roles);
    }
}
