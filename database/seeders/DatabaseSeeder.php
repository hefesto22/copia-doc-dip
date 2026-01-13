<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Crear roles
        $adminRoleId = DB::table('roles')->insertGetId(['name' => 'admin']);
        DB::table('roles')->insert(['name' => 'propietario']);
        DB::table('roles')->insert(['name' => 'encargado']);
        DB::table('roles')->insert(['name' => 'tecnico']);


        // Crear usuario admin
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678'), // Cambia la contraseña si deseas
            'role_id' => $adminRoleId,
        ]);
    }
}
