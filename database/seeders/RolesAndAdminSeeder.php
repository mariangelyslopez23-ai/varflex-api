<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolesAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        Role::firstOrCreate(['name' => 'Administrador']);
        Role::firstOrCreate(['name' => 'Supervisor']);
        Role::firstOrCreate(['name' => 'Operador']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@varflex.com'],
            [
                'name'     => 'Administrador Varflex',
                'password' => bcrypt('Admin123*'),
                'activo'   => true,
            ]
        );
        $admin->assignRole('Administrador');
    }
}