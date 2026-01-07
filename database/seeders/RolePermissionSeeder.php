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
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // User Management
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            
            // Role Management
            'roles.view',
            'roles.create',
            'roles.edit',
            'roles.delete',
            
            // Permission Management
            'permissions.view',
            'permissions.create',
            'permissions.edit',
            'permissions.delete',
            
            // Course Management
            'courses.view',
            'courses.create',
            'courses.edit',
            'courses.delete',
            
            // Module Management
            'modules.view',
            'modules.create',
            'modules.edit',
            'modules.delete',
            
            // Assignment Management
            'assignments.view',
            'assignments.create',
            'assignments.edit',
            'assignments.delete',
            
            // Grade Management
            'grades.view',
            'grades.create',
            'grades.edit',
            'grades.delete',
            
            // Certificate Management
            'certificates.view',
            'certificates.create',
            'certificates.edit',
            'certificates.delete',
            
            // Enrollment Management
            'enrollments.view',
            'enrollments.create',
            'enrollments.edit',
            'enrollments.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission],
                ['guard_name' => 'web']
            );
        }

        // Create roles and assign permissions
        
        // Admin Role - Full Access
        $adminRole = Role::firstOrCreate(
            ['name' => 'Admin'],
            ['guard_name' => 'web']
        );
        $adminRole->givePermissionTo(Permission::all());

        // Teacher Role - Limited Access
        $teacherRole = Role::firstOrCreate(
            ['name' => 'Teacher'],
            ['guard_name' => 'web']
        );
        $teacherRole->givePermissionTo([
            'courses.view',
            'courses.create',
            'courses.edit',
            'modules.view',
            'modules.create',
            'modules.edit',
            'assignments.view',
            'assignments.create',
            'assignments.edit',
            'assignments.delete',
            'grades.view',
            'grades.create',
            'grades.edit',
            'enrollments.view',
            'certificates.view',
            'certificates.create',
        ]);

        // Student Role - View Only
        $studentRole = Role::firstOrCreate(
            ['name' => 'Student'],
            ['guard_name' => 'web']
        );
        $studentRole->givePermissionTo([
            'courses.view',
            'modules.view',
            'assignments.view',
            'grades.view',
            'certificates.view',
        ]);

        $this->command->info('Roles and Permissions created successfully!');
    }
}
