<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Models\Admin;
use App\Models\Teacher;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class UserManagementController extends Controller
{
    /**
     * Display a listing of the users (combined from User, Teacher, Admin tables).
     */
    public function index(Request $request)
    {
        // Collect users from all three tables
        $usersCollection = collect();

        // Get from Users table
        $students = User::select('id', 'name', 'email', 'avatar', 'is_active', 'nim as identifier', 'created_at')
            ->get()
            ->map(function($user) {
                $user->user_type = 'student';
                $user->role_name = 'User';
                $user->role_color = 'primary';
                $user->source_table = 'users';
                return $user;
            });

        // Get from Teachers table
        $teachers = Teacher::select('id', 'name', 'email', 'avatar', 'is_active', 'nip as identifier', 'created_at')
            ->get()
            ->map(function($teacher) {
                $teacher->user_type = 'teacher';
                $teacher->role_name = 'Teacher';
                $teacher->role_color = 'dark';
                $teacher->source_table = 'teachers';
                return $teacher;
            });

        // Get from Admins table
        $admins = Admin::select('id', 'name', 'email', 'avatar', 'is_active', 'created_at')
            ->get()
            ->map(function($admin) {
                $admin->user_type = 'admin';
                $admin->role_name = 'Admin';
                $admin->role_color = 'danger';
                $admin->identifier = null;
                $admin->source_table = 'admins';
                return $admin;
            });

        // Merge all users
        $usersCollection = $usersCollection->merge($students)->merge($teachers)->merge($admins);

        // Apply filters
        if ($request->has('role') && $request->role != '') {
            $usersCollection = $usersCollection->filter(function($user) use ($request) {
                return $user->user_type == strtolower($request->role);
            });
        }

        if ($request->has('status') && $request->status != '') {
            $isActive = $request->status == 'active';
            $usersCollection = $usersCollection->filter(function($user) use ($isActive) {
                return $user->is_active == $isActive;
            });
        }

        if ($request->has('search') && $request->search != '') {
            $search = strtolower($request->search);
            $usersCollection = $usersCollection->filter(function($user) use ($search) {
                return str_contains(strtolower($user->name), $search) ||
                       str_contains(strtolower($user->email), $search) ||
                       ($user->identifier && str_contains(strtolower($user->identifier), $search));
            });
        }

        // Sort by created_at desc
        $usersCollection = $usersCollection->sortByDesc('created_at');

        // Manual pagination
        $perPage = 10;
        $currentPage = $request->get('page', 1);
        $total = $usersCollection->count();
        
        $users = new \Illuminate\Pagination\LengthAwarePaginator(
            $usersCollection->forPage($currentPage, $perPage)->values(),
            $total,
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $roles = Role::all();

        return view('admins.users.index', compact('users', 'roles'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        $roles = Role::all();
        return view('admins.users.create-edit', compact('roles'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(StoreUserRequest $request)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();
            
            // Hash password
            $hashedPassword = Hash::make($data['password']);
            
            // Handle avatar upload
            $avatarPath = null;
            if ($request->hasFile('avatar')) {
                $avatarPath = $request->file('avatar')->store('avatars', 'public');
            }

            // Set default active status
            $isActive = $request->has('is_active') ? true : false;

            // Create user in appropriate table based on role
            if ($request->role === 'admin') {
                Admin::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => $hashedPassword,
                    'avatar' => $avatarPath,
                    'is_active' => $isActive,
                ]);
            } elseif ($request->role === 'teacher') {
                Teacher::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => $hashedPassword,
                    'avatar' => $avatarPath,
                    'is_active' => $isActive,
                    'nip' => $data['nim'] ?? null,
                ]);
            } else {
                User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => $hashedPassword,
                    'avatar' => $avatarPath,
                    'is_active' => $isActive,
                    'nim' => $data['nim'] ?? null,
                ]);
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pengguna berhasil ditambahkan'
                ]);
            }

            return redirect()->route('admin.users.index')
                ->with('success', 'Pengguna berhasil ditambahkan');

        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menambahkan pengguna: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan pengguna: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified user.
     */
    public function show($user)
    {
        $id = $user;
        $user = User::with('roles')->findOrFail($id);
        return view('admins.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit($user)
    {
        $id = $user;
        $type = request()->get('type', 'student');
        
        // Get user from appropriate table
        if ($type === 'admin') {
            $user = Admin::findOrFail($id);
            $user->user_type = 'admin';
        } elseif ($type === 'teacher') {
            $user = Teacher::findOrFail($id);
            $user->user_type = 'teacher';
        } else {
            $user = User::findOrFail($id);
            $user->user_type = 'student';
        }
        
        $roles = Role::all();
        
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'user' => $user
            ]);
        }
        
        return view('admins.users.create-edit', compact('user', 'roles'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(UpdateUserRequest $request, $user)
    {
        $id = $user;
        try {
            DB::beginTransaction();

            $type = $request->get('type', $request->role);
            
            // Get user from appropriate table
            if ($type === 'admin') {
                $user = Admin::findOrFail($id);
            } elseif ($type === 'teacher') {
                $user = Teacher::findOrFail($id);
            } else {
                $user = User::findOrFail($id);
            }

            $data = $request->validated();

            // Update password only if provided
            if ($request->filled('password')) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }

            // Handle avatar upload
            if ($request->hasFile('avatar')) {
                // Delete old avatar
                if ($user->avatar) {
                    Storage::disk('public')->delete($user->avatar);
                }
                $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
            }

            // Update active status
            $data['is_active'] = $request->has('is_active') ? true : false;

            // Handle nim/nip field
            if (isset($data['nim'])) {
                if ($type === 'teacher') {
                    $data['nip'] = $data['nim'];
                    unset($data['nim']);
                } elseif ($type === 'admin') {
                    unset($data['nim']);
                }
            }

            // Remove role field as it's not in the table
            unset($data['role']);

            // Update user
            $user->update($data);

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pengguna berhasil diperbarui'
                ]);
            }

            return redirect()->route('admin.users.index')
                ->with('success', 'Pengguna berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memperbarui pengguna: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui pengguna: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy($user)
    {
        $id = $user;
        try {
            $type = request()->get('type', 'student');
            
            // Get user from appropriate table
            if ($type === 'admin') {
                $user = Admin::findOrFail($id);
            } elseif ($type === 'teacher') {
                $user = Teacher::findOrFail($id);
            } else {
                $user = User::findOrFail($id);
            }

            // Delete avatar if exists
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $user->delete();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pengguna berhasil dihapus'
                ]);
            }

            return redirect()->route('admin.users.index')
                ->with('success', 'Pengguna berhasil dihapus');

        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus pengguna: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Gagal menghapus pengguna: ' . $e->getMessage());
        }
    }

    /**
     * Toggle user active status.
     */
    public function toggleStatus($id)
    {
        try {
            $type = request()->get('type', 'student');
            
            // Get user from appropriate table
            if ($type === 'admin') {
                $user = Admin::findOrFail($id);
            } elseif ($type === 'teacher') {
                $user = Teacher::findOrFail($id);
            } else {
                $user = User::findOrFail($id);
            }
            
            $user->is_active = !$user->is_active;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Status pengguna berhasil diubah',
                'is_active' => $user->is_active
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Map role input to role name.
     */
    private function mapRoleName($role)
    {
        $roleMap = [
            'admin' => 'Admin',
            'teacher' => 'Teacher',
            'student' => 'Student',
        ];

        return $roleMap[$role] ?? 'Student';
    }
}
