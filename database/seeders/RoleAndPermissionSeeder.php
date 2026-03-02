<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Bagian;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        Permission::create(['name' => 'manage users']);
        Permission::create(['name' => 'manage sections']);
        Permission::create(['name' => 'input surat']);
        Permission::create(['name' => 'naikkan surat']);
        Permission::create(['name' => 'disposisi surat']);
        Permission::create(['name' => 'distribusi surat']);
        Permission::create(['name' => 'view all surat']);
        Permission::create(['name' => 'update progres']);

        // Create Roles and Assign Permissions
        $roleSuperAdmin = Role::create(['name' => 'Super Admin']);
        $roleSuperAdmin->givePermissionTo(Permission::all());

        $roleKabag = Role::create(['name' => 'Kepala Bagian']);
        $roleKabag->givePermissionTo([
            'disposisi surat',
            'naikkan surat',
            'update progres',
        ]);

        $roleAdminBagian = Role::create(['name' => 'Admin Bagian']);
        $roleAdminBagian->givePermissionTo([
            'input surat',
            'naikkan surat',
            'distribusi surat',
            'update progres',
        ]);

        // Create Initial Bagian
        $it = Bagian::create(['name' => 'Teknologi Informasi', 'code' => 'IT']);
        $hrd = Bagian::create(['name' => 'Sumber Daya Manusia', 'code' => 'HRD']);

        // Create Initial Users
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@earsip.id',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole($roleSuperAdmin);

        $kabag = User::create([
            'name' => 'Kabag IT',
            'email' => 'kabag.it@earsip.id',
            'password' => bcrypt('password'),
            'bagian_id' => $it->id,
        ]);
        $kabag->assignRole($roleKabag);

        $staff = User::create([
            'name' => 'Admin IT',
            'email' => 'admin.it@earsip.id',
            'password' => bcrypt('password'),
            'bagian_id' => $it->id,
        ]);
        $staff->assignRole($roleAdminBagian);
    }
}
