<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // El orden importa: primero roles, luego usuarios que los usan
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
        ]);
    }
}
