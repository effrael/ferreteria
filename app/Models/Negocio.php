<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

#[Fillable(['nombre', 'ruc', 'direccion', 'telefono', 'email', 'estado', 'tipo_suscripcion', 'suscripcion_inicio'])]
class Negocio extends Model
{
    public const TIPOS_SUSCRIPCION = ['mensual' => 'Mensual', 'anual' => 'Anual'];

    // Días antes del vencimiento en que se avisa "por vencer".
    public const DIAS_AVISO = 7;

    protected static function booted(): void
    {
        // La fecha de fin siempre se calcula: inicio + 1 mes o 1 año (menos un día).
        static::saving(function (Negocio $negocio) {
            $negocio->tipo_suscripcion ??= 'mensual';
            $negocio->suscripcion_inicio ??= today();
            $negocio->suscripcion_fin = self::calcularFin($negocio->tipo_suscripcion, $negocio->suscripcion_inicio);
        });
    }

    /**
     * Ej.: mensual desde el 01/12 → hasta el 31/12; anual desde el 01/12/2026 → hasta el 30/11/2027.
     */
    public static function calcularFin(string $tipo, Carbon|string $inicio): Carbon
    {
        $inicio = Carbon::parse($inicio)->startOfDay();

        return ($tipo === 'anual' ? $inicio->copy()->addYearNoOverflow() : $inicio->copy()->addMonthNoOverflow())->subDay();
    }

    /**
     * Renovar = un periodo más. Si aún está vigente, el nuevo periodo empieza al día
     * siguiente del fin actual; si ya venció, empieza hoy.
     */
    public function renovar(?string $tipo = null): void
    {
        $this->tipo_suscripcion = $tipo ?? $this->tipo_suscripcion;
        $this->suscripcion_inicio = $this->suscripcion_fin && $this->suscripcion_fin->gte(today())
            ? $this->suscripcion_fin->copy()->addDay()
            : today();
        $this->save();
    }

    public function diasRestantes(): ?int
    {
        return $this->suscripcion_fin ? (int) today()->diffInDays($this->suscripcion_fin, false) : null;
    }

    // vigente | por_vencer | vencida
    public function estadoSuscripcion(): string
    {
        $dias = $this->diasRestantes();

        return match (true) {
            $dias === null || $dias < 0 => 'vencida',
            $dias <= self::DIAS_AVISO => 'por_vencer',
            default => 'vigente',
        };
    }

    /**
     * ¿Hay que filtrar los datos por negocio? Sí para todo usuario conectado
     * menos el superadmin, que ve todos los negocios.
     */
    public static function hayFiltro(): bool
    {
        $user = Auth::user();

        return $user !== null && $user->role !== 'superadmin';
    }

    // Negocio del usuario conectado (null si no tiene).
    public static function actualId(): ?int
    {
        return Auth::user()?->negocio_id;
    }

    protected function casts(): array
    {
        return [
            'estado' => 'boolean',
            'suscripcion_inicio' => 'date',
            'suscripcion_fin' => 'date',
        ];
    }

    public function usuarios(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function administradores(): HasMany
    {
        return $this->usuarios()->where('role', 'administrador');
    }
}
