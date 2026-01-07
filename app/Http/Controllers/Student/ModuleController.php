<?php

namespace App\Http\Controllers\Student;

use App\Models\Module;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ModuleController extends Controller
{
    /**
     * Show module details and content
     */
    public function show($moduleId)
    {
        $student = auth()->user();
        
        $module = Module::findOrFail($moduleId);
        
        // Cek apakah student terdaftar di course class ini
        $enrollment = Enrollment::where('student_id', $student->id)
            ->where('course_class_id', $module->course_class_id)
            ->where('is_active', true)
            ->firstOrFail();

        $courseClass = $module->courseClass;
        
        // Get other modules untuk navigasi
        $allModules = $courseClass->modules()
            ->orderBy('order_no')
            ->get();
        
        $currentIndex = $allModules->search(fn($m) => $m->id === $module->id);
        $prevModule = $currentIndex > 0 ? $allModules[$currentIndex - 1] : null;
        $nextModule = $currentIndex < $allModules->count() - 1 ? $allModules[$currentIndex + 1] : null;

        return view('students.modules.show', compact('module', 'courseClass', 'prevModule', 'nextModule', 'allModules'));
    }

    /**
     * Download attachment
     */
    public function downloadAttachment($moduleId)
    {
        $student = auth()->user();
        
        $module = Module::findOrFail($moduleId);
        
        // Cek enrollment
        Enrollment::where('student_id', $student->id)
            ->where('course_class_id', $module->course_class_id)
            ->where('is_active', true)
            ->firstOrFail();

        if (!$module->attachment) {
            return redirect()->back()->with('error', 'Tidak ada file attachment');
        }

        return response()->download(storage_path('app/public/' . $module->attachment));
    }
}
