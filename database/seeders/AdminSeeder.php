<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\User;
use App\Models\Teacher;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles first
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $mahasiswaRole = Role::firstOrCreate(['name' => 'mahasiswa']);
        $teacherRole = Role::firstOrCreate(['name' => 'teacher']);

        // Create Admin
        $admin = Admin::firstOrCreate(
            ['email' => 'admin@university.ac.id'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
                'role_id' => $adminRole->id,
                'is_active' => true,
            ],
        );
        // Assign role dengan guard web (semua role menggunakan guard web)
        $admin->assignRole($adminRole);

        // Create Mahasiswa (User)
        $mahasiswa = User::firstOrCreate(
            ['email' => 'ahmad.fauzi@student.ac.id'],
            [
                'name' => 'Ahmad Fauzi',
                'password' => bcrypt('password'),
                'role_id' => $mahasiswaRole->id,
                'is_active' => true,
                'nim' => '2021110001',
            ],
        );
        $mahasiswa->assignRole($mahasiswaRole);

        // Create Teacher (Dosen)
        $teacher = Teacher::firstOrCreate(
            ['email' => 'budi.santoso@university.ac.id'],
            [
                'name' => 'Budi Santoso',
                'password' => bcrypt('password'),
                'role_id' => $teacherRole->id,
                'is_active' => true,
                'nip' => '198505152010121001',
            ],
        );
        $teacher->assignRole($teacherRole);
    }
}
