<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Module;
use App\Models\CourseClass;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ModuleController extends Controller
{
    /**
     * Display a listing of all modules for the teacher.
     */
    public function index(Request $request)
    {
        if (!Auth::guard('teacher')->check()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk dosen.');
        }
        
        $teacher = Auth::guard('teacher')->user();
        
        $query = Module::with(['courseClass.course'])
            ->whereHas('courseClass', function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id);
            });
        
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
        
        $modules = $query->orderBy('created_at', 'desc')->paginate(10);
        
        // Get classes for filter dropdown
        $classes = CourseClass::where('teacher_id', $teacher->id)
            ->with('course')
            ->get();
        
        return view('teacher.materials.index', compact('modules', 'classes'));
    }

    /**
     * Show the form for creating a new module.
     */
    public function create($classId)
    {
        if (!Auth::guard('teacher')->check()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk dosen.');
        }
        
        $teacher = Auth::guard('teacher')->user();
        
        // Verify teacher owns this class
        $courseClass = CourseClass::where('id', $classId)
            ->where('teacher_id', $teacher->id)
            ->firstOrFail();
        
        return view('teacher.materials.create', compact('courseClass'));
    }

    /**
     * Store a newly created module in storage.
     */
    public function store(Request $request, $classId)
    {
        if (!Auth::guard('teacher')->check()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk dosen.');
        }
        
        $teacher = Auth::guard('teacher')->user();
        
        // Verify teacher owns this class
        $courseClass = CourseClass::where('id', $classId)
            ->where('teacher_id', $teacher->id)
            ->firstOrFail();
        
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:50',
            'content' => 'nullable|string',
            'attachment' => 'nullable|file|max:5120',
            'order_no' => 'nullable|integer|min:0',
        ]);
        
        try {
            DB::beginTransaction();
            
            $data = [
                'course_class_id' => $courseClass->id,
                'title' => $request->title,
                'type' => $request->type,
                'content' => $request->content,
                'order_no' => $request->order_no ?? 0,
                'is_published' => true,
            ];
            
            // Handle file upload
            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $filename = time() . '_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('modules/attachments', $filename, 'public');
                $data['attachment'] = $path;
            }
            
            Module::create($data);
            
            DB::commit();
            return redirect()
                ->route('teacher.classes.show', $classId)
                ->with('success', 'Modul berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menambahkan modul: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified module.
     */
    public function edit($id)
    {
        if (!Auth::guard('teacher')->check()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk dosen.');
        }
        
        $teacher = Auth::guard('teacher')->user();
        
        $module = Module::with('courseClass')
            ->whereHas('courseClass', function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id);
            })
            ->findOrFail($id);
        
        return view('teacher.materials.edit', compact('module'));
    }

    /**
     * Update the specified module in storage.
     */
    public function update(Request $request, $id)
    {
        if (!Auth::guard('teacher')->check()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk dosen.');
        }
        
        $teacher = Auth::guard('teacher')->user();
        
        $module = Module::with('courseClass')
            ->whereHas('courseClass', function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id);
            })
            ->findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:50',
            'content' => 'nullable|string',
            'attachment' => 'nullable|file|max:5120',
            'order_no' => 'nullable|integer|min:0',
        ]);
        
        try {
            DB::beginTransaction();
            
            $data = [
                'title' => $request->title,
                'type' => $request->type,
                'content' => $request->content,
                'order_no' => $request->order_no ?? $module->order_no,
            ];
            
            // Handle file upload
            if ($request->hasFile('attachment')) {
                // Delete old file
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
            return redirect()
                ->route('teacher.classes.show', $module->course_class_id)
                ->with('success', 'Modul berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui modul: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified module from storage.
     */
    public function destroy($id)
    {
        if (!Auth::guard('teacher')->check()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk dosen.');
        }
        
        $teacher = Auth::guard('teacher')->user();
        
        $module = Module::with('courseClass')
            ->whereHas('courseClass', function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id);
            })
            ->findOrFail($id);
        
        $classId = $module->course_class_id;
        
        try {
            // Delete file if exists
            if ($module->attachment && Storage::disk('public')->exists($module->attachment)) {
                Storage::disk('public')->delete($module->attachment);
            }
            
            $module->delete();
            
            return redirect()
                ->route('teacher.classes.show', $classId)
                ->with('success', 'Modul berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus modul: ' . $e->getMessage());
        }
    }
}
