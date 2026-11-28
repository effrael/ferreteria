<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

/**
 * Personal (para iniciar sesión en la demo) y clientes de ejemplo.
 * Datos ficticios. Se puede ejecutar varias veces sin duplicar.
 *
 * Contraseña de todo el personal (y del superadmin): password
 */
class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        // Superadmin: gestiona los negocios. No pertenece a ninguno.
        $superadmin = User::updateOrCreate(['email' => 'superadmin@ferreteria.test'], [
            'name' => 'Superadministrador',
            'password' => Hash::make('password'),
            'role' => 'superadmin',
            'negocio_id' => null,
            'estado' => true,
            'email_verified_at' => now(),
        ]);
        $this->sincronizarRolSpatie($superadmin, 'superadmin');

        // El personal de la demo trabaja en el negocio principal.
        $negocioId = NegocioSeeder::principalId();

        // Personal: administrador, vendedores y almacenero.
        $personal = [
            ['Administrador Ferretería', 'admin@ferreteria.test', 'administrador'],
            ['Lucía Quispe Rojas', 'vendedor@ferreteria.test', 'vendedor'],
            ['Pedro Huamán Torres', 'vendedor2@ferreteria.test', 'vendedor'],
            ['Jorge Mamani Salazar', 'almacen@ferreteria.test', 'almacenero'],
        ];

        foreach ($personal as [$nombre, $email, $rol]) {
            $user = User::updateOrCreate(['email' => $email], [
                'name' => $nombre,
                'password' => Hash::make('password'),
                'role' => $rol,
                'negocio_id' => $negocioId,
                'estado' => true,
                'email_verified_at' => now(),
            ]);

            $this->sincronizarRolSpatie($user, $rol);
        }

        // Clientes: personas con DNI (boleta) y empresas con RUC (factura).
        // No inician sesión: su contraseña es aleatoria, igual que en UserController.
        $clientes = [
            ['María Fernández Gutiérrez', '45781236', 'maria.fernandez@correo.test', 'Jr. Los Pinos 345, San Juan de Lurigancho, Lima'],
            ['José Luis Ramos Vargas', '41239876', null, 'Av. Próceres 1520, Santa Anita, Lima'],
            ['Rosa Elena Chávez Cruz', '70456123', 'rosa.chavez@correo.test', 'Calle Los Olivos 210, Los Olivos, Lima'],
            ['Juan Carlos Pérez Díaz', '46120987', null, 'Mz. B Lt. 12, Villa El Salvador, Lima'],
            ['Constructora Los Álamos S.A.C.', '20604567891', 'compras@losalamos.test', 'Av. Javier Prado Este 4200, Surco, Lima'],
            ['Inversiones Inmobiliarias Mendoza E.I.R.L.', '20557891234', 'logistica@inmendoza.test', 'Av. Universitaria 3050, San Miguel, Lima'],
            ['Servicios Eléctricos Hermanos Soto S.R.L.', '20601928374', null, 'Jr. Huánuco 880, Breña, Lima'],
        ];

        foreach ($clientes as [$nombre, $documento, $email, $direccion]) {
            $user = User::updateOrCreate(['negocio_id' => $negocioId, 'documento' => $documento], [
                'name' => $nombre,
                'email' => $email,
                'direccion' => $direccion,
                'password' => Hash::make(Str::random(16)),
                'role' => 'cliente',
                'negocio_id' => $negocioId,
                'estado' => true,
            ]);

            $this->sincronizarRolSpatie($user, 'cliente');
        }
    }

    private function sincronizarRolSpatie(User $user, string $rol): void
    {
        if (Role::where('name', $rol)->where('guard_name', 'web')->exists()) {
            $user->syncRoles([$rol]);
        }
    }
}
