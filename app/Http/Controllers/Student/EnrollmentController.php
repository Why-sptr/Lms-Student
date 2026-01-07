<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\CourseClass;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    /**
     * List kursus yang available untuk di-enroll
     */
    public function index()
    {
        $student = auth()->user();
        
        // Ambil kursus yang sudah di-enroll
        $enrolledClassIds = $student->enrollments()->pluck('course_class_id');
        
        // Ambil kelas yang available dan belum di-enroll
        $availableClasses = CourseClass::with(['course', 'teacher'])
            ->where('status', CourseClass::STATUS_ACTIVE)
            ->whereNotIn('id', $enrolledClassIds)
            ->paginate(12);

        $enrolledClasses = $student->enrollments()
            ->with(['courseClass.course', 'courseClass.teacher'])
            ->paginate(6);

        return view('students.enrollments.index', compact('availableClasses', 'enrolledClasses'));
    }

    /**
     * Enroll student ke kursus
     */
    public function store(Request $request)
    {
        $request->validate([
            'course_class_id' => 'required|exists:course_classes,id',
        ]);

        $student = auth()->user();
        $courseClass = CourseClass::findOrFail($request->course_class_id);

        // Cek apakah sudah enrolled
        $existing = Enrollment::where('student_id', $student->id)
            ->where('course_class_id', $courseClass->id)
            ->withTrashed()
            ->first();

        if ($existing && !$existing->trashed()) {
            return redirect()->back()->with('error', 'Anda sudah terdaftar di kelas ini');
        }

        // Cek kapasitas kelas
        $enrolledCount = Enrollment::where('course_class_id', $courseClass->id)
            ->where('is_active', true)
            ->count();

        if ($enrolledCount >= $courseClass->max_student) {
            return redirect()->back()->with('error', 'Kapasitas kelas sudah penuh');
        }

        // Buat enrollment baru atau restore yang lama
        if ($existing && $existing->trashed()) {
            $existing->restore();
            $existing->update([
                'is_active' => true,
                'enroll_date' => now(),
            ]);
        } else {
            Enrollment::create([
                'student_id' => $student->id,
                'course_class_id' => $courseClass->id,
                'enroll_date' => now(),
                'is_active' => true,
            ]);
        }

        return redirect()->route('enrollments.index')->with('success', 'Berhasil mendaftar kelas ' . $courseClass->title);
    }

    /**
     * Unenroll dari kelas
     */
    public function destroy($enrollmentId)
    {
        $student = auth()->user();
        
        $enrollment = Enrollment::findOrFail($enrollmentId);

        // Pastikan enrollment milik student yang login
        if ($enrollment->student_id !== $student->id) {
            abort(403);
        }

        $enrollment->update(['is_active' => false]);

        return redirect()->back()->with('success', 'Berhasil keluar dari kelas');
    }

    /**
     * Show enrollment details
     */
    public function show($enrollmentId)
    {
        $student = auth()->user();
        
        $enrollment = Enrollment::with([
            'courseClass.course',
            'courseClass.teacher',
            'courseClass.modules',
            'courseClass.assignments',
        ])
        ->findOrFail($enrollmentId);

        // Pastikan enrollment milik student
        if ($enrollment->student_id !== $student->id) {
            abort(403);
        }

        return view('students.enrollments.show', compact('enrollment'));
    }
}
