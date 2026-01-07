<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CourseCategoryController extends Controller
{
    /**
     * Display a listing of the course categories.
     */
    public function index(Request $request)
    {
        $query = CourseCategory::query();

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $categories = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admins.course-categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new course category.
     */
    public function create()
    {
        return view('admins.course-categories.create-edit');
    }

    /**
     * Store a newly created course category in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:course_categories,name',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Nama kategori wajib diisi',
            'name.unique' => 'Nama kategori sudah digunakan',
        ]);

        try {
            DB::beginTransaction();

            CourseCategory::create([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'description' => $request->description,
            ]);

            DB::commit();

            return redirect()->route('admin.course-categories.index')
                ->with('success', 'Kategori kursus berhasil ditambahkan');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan kategori: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified course category.
     */
    public function edit(CourseCategory $courseCategory)
    {
        return view('admins.course-categories.create-edit', compact('courseCategory'));
    }

    /**
     * Update the specified course category in storage.
     */
    public function update(Request $request, CourseCategory $courseCategory)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:course_categories,name,' . $courseCategory->id,
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Nama kategori wajib diisi',
            'name.unique' => 'Nama kategori sudah digunakan',
        ]);

        try {
            DB::beginTransaction();

            $courseCategory->update([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'description' => $request->description,
            ]);

            DB::commit();

            return redirect()->route('admin.course-categories.index')
                ->with('success', 'Kategori kursus berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui kategori: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified course category from storage.
     */
    public function destroy(CourseCategory $courseCategory)
    {
        try {
            // Check if category has courses
            if ($courseCategory->courses()->count() > 0) {
                return redirect()->back()
                    ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki kursus terkait');
            }

            $courseCategory->delete();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Kategori berhasil dihapus'
                ]);
            }

            return redirect()->route('admin.course-categories.index')
                ->with('success', 'Kategori kursus berhasil dihapus');

        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus kategori: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Gagal menghapus kategori: ' . $e->getMessage());
        }
    }
}
