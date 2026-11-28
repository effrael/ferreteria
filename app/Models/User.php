<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password', 'role', 'estado', 'documento', 'direccion'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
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
        if (! in_array($this->role, ['administrador', 'vendedor', 'almacenero'], true)) {
            return 'Los clientes no tienen acceso al sistema.';
        }

        if (! ($this->estado ?? true)) {
            return 'Tu cuenta está desactivada. Comunícate con el administrador.';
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

    public function tieneRol(string ...$roles): bool
    {
        return in_array($this->role, $roles);
    }
}
