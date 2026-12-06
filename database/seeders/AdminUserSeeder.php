<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ligabasketabancay.pe'],
            [
                'name' => 'Administrador Liga Abancay',
                'password' => Hash::make('AdminAbancay2026!'),
                'role' => User::ROLE_ADMIN,
            ]
        );

        User::updateOrCreate(
            ['email' => 'planillero@ligabasketabancay.pe'],
            [
                'name' => 'Planillero Mesa Oficial',
                'password' => Hash::make('Planillero2026!'),
                'role' => User::ROLE_PLANILLERO,
            ]
        );

        User::updateOrCreate(
            ['email' => 'usuario@ligabasketabancay.pe'],
            [
                'name' => 'Aficionado Liga Abancay',
                'password' => Hash::make('Usuario2026!'),
                'role' => User::ROLE_USER,
            ]
        );
    }
}
