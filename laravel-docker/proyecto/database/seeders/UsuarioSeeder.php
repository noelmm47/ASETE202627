<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        Usuario::create([
            'email'         => 'admin@demo.com',
            'password_hash' => Hash::make('admin123'),
            'rol'           => 'admin',
        ]);

        Usuario::create([
            'email'         => 'user@demo.com',
            'password_hash' => Hash::make('user123'),
            'rol'           => 'user',
        ]);
    }
}