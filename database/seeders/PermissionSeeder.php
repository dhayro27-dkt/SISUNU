<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::create(['name' => 'superadmin', 'description' => 'Super Administrador']);
        $permissions = config('json.permissions');

        foreach($permissions as $permission){
            Permission::create($permission)->assignRole($role);
        }

        User::create(config('project.admin.user'))->assignRole('superadmin');
    }
}
