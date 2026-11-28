<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            NegocioSeeder::class, // primero: los demás datos pertenecen a un negocio
            // Catálogos e inventario de ferretería (Perú)
            CategoriaSeeder::class,
            MarcaSeeder::class,
            UnidadMedidaSeeder::class,
            ProductoSeeder::class,
            ProveedorSeeder::class,
            // Personal (contraseña: password) y clientes de ejemplo
            UsuarioSeeder::class,
        ]);

        // User::factory(10)->create();

        // Si el usuario ya existe (db:seed sobre una base con datos), no se vuelve a crear.
        if (! User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }
    }
}
