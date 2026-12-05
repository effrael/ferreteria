<?php

namespace App\Http\Controllers;

use App\Models\Negocio;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    // El superadmin no aparece aquí: se gestiona desde Negocios.
    private const ROLES_PERSONAL = ['administrador', 'vendedor', 'almacenero'];

    /**
     * ?tipo=clientes (por defecto): módulo Clientes (role = 'cliente').
     * ?tipo=personal (solo administrador): administradores, vendedores y almaceneros.
     */
    public function index(Request $request): View
    {
        $buscar = $request->input('buscar');
        $filtro = $request->input('filtro', 'todos');
        $tipo = $this->tipo($request);

        $usuarios = $this->delNegocio()
            ->when($tipo === 'clientes', fn ($q) => $q->where('role', 'cliente'))
            ->when($tipo === 'personal', fn ($q) => $q->whereIn('role', self::ROLES_PERSONAL))
            ->when($buscar, function ($query) use ($buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('name', 'like', "%{$buscar}%")
                      ->orWhere('email', 'like', "%{$buscar}%")
                      ->orWhere('documento', 'like', "%{$buscar}%");
                });
            })
            ->when($filtro === 'activos', fn ($q) => $q->where('estado', true))
            ->when($filtro === 'inactivos', fn ($q) => $q->where('estado', false))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        // Totales para las pestañas Clientes / Personal.
        $conteos = [
            'clientes' => $this->delNegocio()->where('role', 'cliente')->count(),
            'personal' => $this->delNegocio()->whereIn('role', self::ROLES_PERSONAL)->count(),
        ];

        return view('usuarios.index', compact('usuarios', 'filtro', 'tipo', 'conteos'));
    }

    public function create(Request $request): View
    {
        $user = new User([
            'role'   => $this->tipo($request) === 'personal' ? 'vendedor' : 'cliente',
            'estado' => true,
        ]);

        return view('usuarios.create', compact('user'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);

        if ($datos['role'] === 'cliente') {
            $datos['password'] = Str::random(16);
        }

        // El nuevo usuario queda en el mismo negocio que quien lo registra.
        $datos['negocio_id'] = Auth::user()->negocio_id;

        $user = User::create($datos);
        $this->sincronizarRolSpatie($user, $datos['role']);

        return $this->volverAlListado($user)
            ->with('success', 'Registro creado correctamente.');
    }

    public function show(User $user): View
    {
        $this->autorizarGestion($user);

        return view('usuarios.show', compact('user'));
    }

    public function edit(User $user): View
    {
        $this->autorizarGestion($user);

        return view('usuarios.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->autorizarGestion($user);
        $datos = $this->validar($request, $user);

        if (empty($datos['password'])) {
            unset($datos['password']);
        }

        $user->update($datos);
        $this->sincronizarRolSpatie($user, $datos['role']);

        return $this->volverAlListado($user)
            ->with('success', 'Registro actualizado correctamente.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->autorizarGestion($user);

        if ($user->id === Auth::id()) {
            return $this->volverAlListado($user)
                ->with('error', 'No puedes desactivar tu propia cuenta.');
        }

        $nuevoEstado = ! $user->estado;
        $user->update(['estado' => $nuevoEstado]);

        $accion = $nuevoEstado ? 'activado' : 'desactivado';

        return $this->volverAlListado($user)
            ->with('success', "El usuario «{$user->name}» fue {$accion}.");
    }

    private function validar(Request $request, ?User $user = null): array
    {
        $esCliente = $request->input('role') === 'cliente';

        return $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            // El vendedor solo gestiona clientes; el administrador puede asignar cualquier rol.
            'role'     => ['required', Rule::in($this->rolesPermitidos())],
            'password' => [
                ($user || $esCliente) ? 'nullable' : 'required',
                'string',
                'min:8',
                'confirmed',
            ],
            'estado'   => ['boolean'],
            // Igual que el registro rápido del punto de venta (ClienteRapidoController).
            'documento' => [
                'nullable',
                'string',
                'regex:/^(?:\d{8}|\d{11})$/',
                Rule::unique('users', 'documento')->where('negocio_id', Negocio::actualId())->ignore($user),
            ],
            'direccion' => ['nullable', 'string', 'max:255'],
        ], [
            'documento.regex'  => 'El documento debe ser un DNI de 8 dígitos o un RUC de 11 dígitos.',
            'documento.unique' => 'Ya existe un cliente registrado con este documento.',
        ], [
            'name'     => 'nombre',
            'email'    => 'correo electrónico',
            'role'     => 'rol',
            'password' => 'contraseña',
            'direccion' => 'dirección',
        ]);
    }

    private function tipo(Request $request): string
    {
        return Auth::user()->role === 'administrador' && $request->input('tipo') === 'personal'
            ? 'personal'
            : 'clientes';
    }

    private function volverAlListado(User $user): RedirectResponse
    {
        return redirect()->route('admin.usuarios.index', $user->role === 'cliente' ? [] : ['tipo' => 'personal']);
    }

    // Clientes y personal del negocio del usuario conectado.
    private function delNegocio()
    {
        return User::where('negocio_id', Negocio::actualId());
    }

    private function rolesPermitidos(): array
    {
        return Auth::user()->role === 'administrador'
            ? ['administrador', 'vendedor', 'almacenero', 'cliente']
            : ['cliente'];
    }

    /**
     * Un vendedor solo gestiona clientes.
     */
    private function autorizarGestion(User $user): void
    {
        // Usuarios de otro negocio: como si no existieran.
        if ($user->negocio_id !== Negocio::actualId()) {
            abort(404);
        }

        if (! in_array($user->role, $this->rolesPermitidos(), true)) {
            abort(403, 'Solo puedes gestionar clientes.');
        }
    }

    private function sincronizarRolSpatie(User $user, string $rol): void
    {
        if (Role::where('name', $rol)->where('guard_name', 'web')->exists()) {
            $user->syncRoles([$rol]);
        }
    }
}
