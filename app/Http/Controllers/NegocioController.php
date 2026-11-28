<?php

namespace App\Http\Controllers;

use App\Models\Negocio;
use App\Models\Producto;
use App\Models\User;
use App\Models\Ventas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

/**
 * Panel del superadmin: negocios que usan el sistema y su administrador.
 */
class NegocioController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->query('buscar', ''));

        $negocios = Negocio::withCount('usuarios')
            ->with('administradores:id,name,email,negocio_id')
            ->when($buscar !== '', fn ($q) => $q->where(function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")->orWhere('ruc', 'like', "%{$buscar}%");
            }))
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        $resumen = [
            'negocios' => Negocio::count(),
            'activos' => Negocio::where('estado', true)->count(),
            'usuarios' => User::whereNotNull('negocio_id')->count(),
            'por_vencer' => Negocio::whereBetween('suscripcion_fin', [today(), today()->addDays(Negocio::DIAS_AVISO)])->count(),
            'vencidas' => Negocio::where('suscripcion_fin', '<', today())->count(),
        ];

        return view('admin.negocios.index', compact('negocios', 'resumen', 'buscar'));
    }

    public function create(): View
    {
        return view('admin.negocios.create', ['negocio' => new Negocio([
            'estado' => false, // empieza inactivo; se marca "activo" para habilitarlo
            'tipo_suscripcion' => 'mensual',
            'suscripcion_inicio' => today(),
        ])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validarNegocio($request);
        $admin = $request->validate([
            'admin_nombre' => ['required', 'string', 'max:255'],
            'admin_email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'admin_password' => ['required', 'confirmed', Password::defaults()],
        ], [], [
            'admin_nombre' => 'nombre del administrador',
            'admin_email' => 'correo del administrador',
            'admin_password' => 'contraseña',
        ]);

        $negocio = DB::transaction(function () use ($datos, $admin) {
            $negocio = Negocio::create($datos);

            $usuario = User::create([
                'name' => $admin['admin_nombre'],
                'email' => $admin['admin_email'],
                'password' => $admin['admin_password'],
                'role' => 'administrador',
                'negocio_id' => $negocio->id,
                'estado' => true,
            ]);

            if (Role::where('name', 'administrador')->where('guard_name', 'web')->exists()) {
                $usuario->syncRoles(['administrador']);
            }

            return $negocio;
        });

        return redirect()->route('admin.negocios.show', $negocio)
            ->with('success', "Negocio «{$negocio->nombre}» registrado con su administrador.");
    }

    public function show(Negocio $negocio): View
    {
        $usuarios = $negocio->usuarios()->orderBy('role')->orderBy('name')->get();

        // El superadmin no tiene filtro por negocio: se filtra a mano.
        $ventas = Ventas::where('negocio_id', $negocio->id);

        $resumen = [
            'personal' => $usuarios->where('role', '!=', 'cliente')->count(),
            'productos' => Producto::where('negocio_id', $negocio->id)->count(),
            'ventas' => (clone $ventas)->where('estado', true)->count(),
            'total' => (float) (clone $ventas)->where('estado', true)->sum('total'),
            'anuladas' => (clone $ventas)->where('estado', false)->count(),
        ];

        $ultimasVentas = (clone $ventas)->with('vendedor:id,name')->latest()->limit(5)->get();

        return view('admin.negocios.show', compact('negocio', 'usuarios', 'resumen', 'ultimasVentas'));
    }

    public function edit(Negocio $negocio): View
    {
        return view('admin.negocios.edit', compact('negocio'));
    }

    public function update(Request $request, Negocio $negocio): RedirectResponse
    {
        $negocio->update($this->validarNegocio($request, $negocio));

        return redirect()->route('admin.negocios.show', $negocio)
            ->with('success', "Negocio «{$negocio->nombre}» actualizado.");
    }

    /**
     * No se borra: se activa o desactiva. Desactivado, su personal no puede iniciar sesión.
     */
    public function destroy(Negocio $negocio): RedirectResponse
    {
        $negocio->update(['estado' => ! $negocio->estado]);

        $accion = $negocio->estado ? 'activado' : 'desactivado';

        return redirect()->route('admin.negocios.index')
            ->with('success', "Negocio «{$negocio->nombre}» {$accion}.");
    }

    /**
     * Registra el pago de un periodo más (mensual o anual).
     */
    public function renovar(Request $request, Negocio $negocio): RedirectResponse
    {
        $datos = $request->validate([
            'tipo_suscripcion' => ['required', Rule::in(array_keys(Negocio::TIPOS_SUSCRIPCION))],
        ]);

        $negocio->renovar($datos['tipo_suscripcion']);

        return redirect()->route('admin.negocios.show', $negocio)
            ->with('success', "Suscripción renovada hasta el {$negocio->suscripcion_fin->format('d/m/Y')}.");
    }

    private function validarNegocio(Request $request, ?Negocio $negocio = null): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'ruc' => ['nullable', 'digits:11', Rule::unique('negocios', 'ruc')->ignore($negocio)],
            'direccion' => ['nullable', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\s()-]+$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'estado' => ['boolean'],
            'tipo_suscripcion' => ['required', Rule::in(array_keys(Negocio::TIPOS_SUSCRIPCION))],
            'suscripcion_inicio' => ['required', 'date'],
        ], [
            'ruc.digits' => 'El RUC debe tener 11 dígitos.',
            'telefono.regex' => 'El teléfono solo puede tener números, espacios, +, - y paréntesis.',
        ], [
            'tipo_suscripcion' => 'tipo de suscripción',
            'suscripcion_inicio' => 'fecha de inicio',
        ]);
    }
}
