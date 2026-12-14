<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $rolAdmin = Role::where('nombre', 'administrador')->firstOrFail();

        User::updateOrCreate(
            ['email' => 'admin@cafesito.test'],   // Se busca por correo
            [
                'name'     => 'Administrador Cafesito',
                'password' => 'Cambiar_2026*',   // SOLO DESARROLLO. El modelo la cifra sola (cast hashed)
                'role_id'  => $rolAdmin->id,
                'activo'   => true,
            ]
        );
    }
}
