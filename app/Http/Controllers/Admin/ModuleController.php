<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\CourseClass;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ModuleController extends Controller
{
    public function index(Request $request)
    {
        $query = Module::with(['courseClass.course', 'courseClass.teacher']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%");
            });
        }

        if ($request->filled('class')) {
            $query->where('course_class_id', $request->input('class'));
        }

        if ($request->filled('published')) {
            $query->where('is_published', (bool) $request->input('published'));
        }

        // If teacher, restrict to their classes
        $user = auth()->user();
        if ($user && get_class($user) === \App\Models\Teacher::class) {
            $query->whereHas('courseClass', function ($q) use ($user) {
                $q->where('teacher_id', $user->getKey());
            });
        }

        $modules = $query->orderBy('created_at', 'desc')->paginate(10);

        // Classes list for filter/form
        $classesQuery = CourseClass::query();
        if ($user && get_class($user) === \App\Models\Teacher::class) {
            $classesQuery->where('teacher_id', $user->getKey());
        }
        $classes = $classesQuery->with('course')->get();

        return view('admins.modules.index', compact('modules', 'classes'));
    }

    public function create()
    {
        $user = auth()->user();
        // Courses list: admin gets all, teacher only courses where they have classes
        $coursesQuery = Course::query();
        if ($user && get_class($user) === \App\Models\Teacher::class) {
            $coursesQuery->whereHas('classes', function($q) use ($user){
                $q->where('teacher_id', $user->getKey());
            });
        }
        $courses = $coursesQuery->orderBy('title')->get(['id','title']);
        // Provide initial classes list so users see options before selecting course
        $classesQuery = CourseClass::with('course');
        if ($user && get_class($user) === \App\Models\Teacher::class) {
            $classesQuery->where('teacher_id', $user->getKey());
        }
        $classes = $classesQuery->orderBy('title')->get();
        return view('admins.modules.create-edit', compact('courses','classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_class_id' => 'required|exists:course_classes,id',
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:50',
            'content' => 'nullable|string',
            'attachment' => 'nullable|file|max:5120',
            'order_no' => 'required|integer|min:0',
            'is_published' => 'required|boolean',
        ]);

        try {
            DB::beginTransaction();

            $data = $request->only(['course_class_id', 'title', 'type', 'content', 'order_no']);
            $data['is_published'] = (bool) $request->boolean('is_published');

            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $filename = time() . '_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('modules/attachments', $filename, 'public');
                $data['attachment'] = $path;
            }

            Module::create($data);

            DB::commit();
            return redirect()->route('admin.modules.index')->with('success', 'Modul berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menambahkan modul: ' . $e->getMessage());
        }
    }

    public function edit(Module $module)
    {
        $user = auth()->user();
        if (!$module->relationLoaded('courseClass')) {
            $module->load('courseClass.course');
        }
        if ($user && get_class($user) === \App\Models\Teacher::class) {
            if (!$module->courseClass || $module->courseClass->teacher_id !== $user->getKey()) {
                abort(403);
            }
        }
        $coursesQuery = Course::query();
        if ($user && get_class($user) === \App\Models\Teacher::class) {
            $coursesQuery->whereHas('classes', function($q) use ($user){
                $q->where('teacher_id', $user->getKey());
            });
        }
        $courses = $coursesQuery->orderBy('title')->get(['id','title']);
        // Also pass classes list for fallback display
        $classesQuery = CourseClass::with('course');
        if ($user && get_class($user) === \App\Models\Teacher::class) {
            $classesQuery->where('teacher_id', $user->getKey());
        }
        $classes = $classesQuery->orderBy('title')->get();
        return view('admins.modules.create-edit', compact('module','courses','classes'));
    }

    public function update(Request $request, Module $module)
    {
        $user = auth()->user();
        if ($user && get_class($user) === \App\Models\Teacher::class) {
            if (!$module->relationLoaded('courseClass')) {
                $module->load('courseClass');
            }
            if (!$module->courseClass || $module->courseClass->teacher_id !== $user->getKey()) {
                abort(403);
            }
        }

        $request->validate([
            'course_class_id' => 'required|exists:course_classes,id',
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:50',
            'content' => 'nullable|string',
            'attachment' => 'nullable|file|max:5120',
            'order_no' => 'required|integer|min:0',
            'is_published' => 'required|boolean',
        ]);

        try {
            DB::beginTransaction();

            $data = $request->only(['course_class_id', 'title', 'type', 'content', 'order_no']);
            $data['is_published'] = (bool) $request->boolean('is_published');

            if ($request->hasFile('attachment')) {
                if ($module->attachment && Storage::disk('public')->exists($module->attachment)) {
                    Storage::disk('public')->delete($module->attachment);
                }
                $file = $request->file('attachment');
                $filename = time() . '_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('modules/attachments', $filename, 'public');
                $data['attachment'] = $path;
            }

            $module->update($data);

            DB::commit();
            return redirect()->route('admin.modules.index')->with('success', 'Modul berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui modul: ' . $e->getMessage());
        }
    }

    public function destroy(Module $module)
    {
        $user = auth()->user();
        if ($user && get_class($user) === \App\Models\Teacher::class) {
            if (!$module->relationLoaded('courseClass')) {
                $module->load('courseClass');
            }
            if (!$module->courseClass || $module->courseClass->teacher_id !== $user->getKey()) {
                abort(403);
            }
        }

        try {
            if ($module->attachment && Storage::disk('public')->exists($module->attachment)) {
                Storage::disk('public')->delete($module->attachment);
            }
            $module->delete();
            return redirect()->route('admin.modules.index')->with('success', 'Modul berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus modul: ' . $e->getMessage());
        }
    }
}
