<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;

class PermissionController extends Controller
{
    /**
     * Display a listing of the permissions.
     */
    public function index(Request $request)
    {
        $query = Permission::query();

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        $permissions = $query->orderBy('name', 'asc')->paginate(15);

        // Group permissions by module for display
        $groupedPermissions = Permission::all()->groupBy(function($permission) {
            $parts = explode('.', $permission->name);
            return $parts[0] ?? 'other';
        });

        return view('admins.permissions.index', compact('permissions', 'groupedPermissions'));
    }

    /**
     * Show the form for creating a new permission.
     */
    public function create()
    {
        return view('admins.permissions.create-edit');
    }

    /**
     * Store a newly created permission in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
        ], [
            'name.required' => 'Nama permission wajib diisi',
            'name.unique' => 'Nama permission sudah digunakan',
        ]);

        try {
            Permission::create([
                'name' => $request->name,
                'guard_name' => 'web',
            ]);

            return redirect()->route('admin.permissions.index')
                ->with('success', 'Permission berhasil ditambahkan');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan permission: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified permission.
     */
    public function edit(Permission $permission)
    {
        return view('admins.permissions.create-edit', compact('permission'));
    }

    /**
     * Update the specified permission in storage.
     */
    public function update(Request $request, Permission $permission)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $permission->id,
        ], [
            'name.required' => 'Nama permission wajib diisi',
            'name.unique' => 'Nama permission sudah digunakan',
        ]);

        try {
            $permission->update([
                'name' => $request->name,
            ]);

            return redirect()->route('admin.permissions.index')
                ->with('success', 'Permission berhasil diperbarui');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui permission: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified permission from storage.
     */
    public function destroy(Permission $permission)
    {
        try {
            $permission->delete();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Permission berhasil dihapus'
                ]);
            }

            return redirect()->route('admin.permissions.index')
                ->with('success', 'Permission berhasil dihapus');

        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus permission: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Gagal menghapus permission: ' . $e->getMessage());
        }
    }

    /**
     * Initialize default permissions.
     */
    public function initializePermissions()
    {
        try {
            DB::beginTransaction();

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
            ];

            foreach ($permissions as $permission) {
                Permission::firstOrCreate(
                    ['name' => $permission],
                    ['guard_name' => 'web']
                );
            }

            DB::commit();

            return redirect()->route('admin.permissions.index')
                ->with('success', 'Default permissions berhasil diinisialisasi');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menginisialisasi permissions: ' . $e->getMessage());
        }
    }
}
