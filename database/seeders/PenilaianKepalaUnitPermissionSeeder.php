<?php

namespace Database\Seeders;

use App\Models\Permission_group;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PenilaianKepalaUnitPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissiongroup = Permission_group::firstOrCreate([
            'name' => 'Penilaian Kepala Unit',
        ]);

        $perms = [
            'penilaiankepalaunit.index',
            'penilaiankepalaunit.create',
            'penilaiankepalaunit.edit',
            'penilaiankepalaunit.delete',
        ];

        foreach ($perms as $perm) {
            Permission::firstOrCreate([
                'name' => $perm,
                'id_permission_group' => $permissiongroup->id,
            ]);
        }

        $permissions = Permission::where('id_permission_group', $permissiongroup->id)->get();
        $role = Role::findById(1);
        if ($role) {
            $role->givePermissionTo($permissions);
        }
    }
}
