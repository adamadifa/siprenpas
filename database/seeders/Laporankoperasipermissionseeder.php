<?php

namespace Database\Seeders;

use App\Models\Permission_group;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class Laporankoperasipermissionseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissiongroup = Permission_group::firstOrCreate([
            'name' => 'laporankoperasi',
        ]);

        Permission::firstOrCreate([
            'name' => 'laporankoperasi.index',
            'id_permission_group' => $permissiongroup->id,
        ]);

        $permissions = Permission::where('id_permission_group', $permissiongroup->id)->get();
        $role = Role::where('name', 'super admin')->first() ?? Role::findById(1);
        if ($role) {
            $role->givePermissionTo($permissions);
        }
    }
}
