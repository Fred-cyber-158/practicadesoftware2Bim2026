<?php
namespace database\seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        // Administrador
        User::create([
            'name' => 'Freddy Administrador',
            'email' => 'admin@solar.com',
            'password' => Hash::make('123456'),
            'rol' => 'Administrador'
        ]);

        // Invitado
        User::create([
            'name' => 'Ana Invitado',
            'email' => 'invitado@solar.com',
            'password' => Hash::make('456789'),
            'rol' => 'Invitado'
        ]);
    }
}