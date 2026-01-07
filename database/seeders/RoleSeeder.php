<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Role Admin
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminPermissions = Permission::whereIn('name', ['permission', 'role', 'admin'])->get();
        $adminRole->syncPermissions($adminPermissions);

        // Role Mahasiswa (User)
        $studentRole = Role::firstOrCreate(['name' => 'student']);
        // Mahasiswa tidak perlu permission khusus

        // Role Teacher (Dosen)
        $teacherRole = Role::firstOrCreate(['name' => 'teacher']);
        // Teacher tidak perlu permission khusus untuk saat ini
    }
}
