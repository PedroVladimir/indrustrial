<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'crear usuarios',
            'editar usuarios',
            'eliminar usuarios',
            'ver usuarios',
            'crear unidades',
            'editar unidades',
            'eliminar unidades',
            'ver unidades'
        ];
        //creacion de permisos
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

         // Crear roles y asignar permisos
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $editor = Role::firstOrCreate(['name' => 'editor']);
        $visita = Role::firstOrCreate(['name' => 'visitante']);

        $allPermissions = Permission::whereIn('name', $permissions)->get();
        $editorPermissions = Permission::whereIn('name', ['crear artículos', 'editar artículos', 'ver artículos'])->get();
        $visitantePermissions = Permission::where('name', 'ver artículos')->get();

        $admin->syncPermissions($allPermissions);
        $editor->syncPermissions($editorPermissions);
        $visita->syncPermissions($visitantePermissions);
    }
}
