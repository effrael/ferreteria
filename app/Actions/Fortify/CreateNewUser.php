<?php

namespace App\Actions\Fortify;

use App\Models\Negocio;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Spatie\Permission\Models\Role;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Quien se registra desde /register crea su negocio y entra como su administrador.
     *
     * @param  array<string, string>  $input
     *
     * @throws ValidationException
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'negocio' => ['required', 'string', 'max:150'],
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'password' => $this->passwordRules(),
        ], [], [
            'negocio' => 'nombre del negocio',
            'name' => 'nombre',
            'email' => 'correo electrónico',
            'password' => 'contraseña',
        ])->validate();

        $user = DB::transaction(function () use ($input) {
            // Inactivo hasta que el superadmin lo active (ver Negocios).
            $negocio = Negocio::create(['nombre' => $input['negocio'], 'estado' => false]);

            return User::create([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => Hash::make($input['password']),
                'role' => 'administrador',
                'negocio_id' => $negocio->id,
                'estado' => true,
            ]);
        });

        // Mantiene sincronizado el rol de Spatie, igual que UserController.
        if (Role::where('name', 'administrador')->where('guard_name', 'web')->exists()) {
            $user->syncRoles(['administrador']);
        }

        return $user;
    }
}
