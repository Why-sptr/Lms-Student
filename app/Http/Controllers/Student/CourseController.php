<?php

namespace App\Http\Controllers\Student;

use App\Models\Enrollment;
use App\Models\CourseClass;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CourseController extends Controller
{
    /**
     * Display a listing of enrolled courses
     */
    public function index()
    {
        $student = auth()->user();

        $enrolledClasses = $student->enrollments()
            ->where('is_active', true)
            ->with(['courseClass.course', 'courseClass.teacher', 'courseClass.modules', 'courseClass.assignments'])
            ->paginate(12);

        return view('students.courses.index', compact('enrolledClasses'));
    }

    /**
     * Display the specified course
     */
    public function show($courseClassId)
    {
        $student = auth()->user();

        $enrollment = Enrollment::where('student_id', $student->id)
            ->where('course_class_id', $courseClassId)
            ->where('is_active', true)
            ->with([
                'courseClass.course',
                'courseClass.teacher',
                'courseClass.modules',
                'courseClass.assignments.questions',
            ])
            ->firstOrFail();

        $courseClass = $enrollment->courseClass;
        $modules = $courseClass->modules()
            ->orderBy('order_no')
            ->get();

        $assignments = $courseClass->assignments()
            ->with('questions')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('students.courses.show', compact('enrollment', 'courseClass', 'modules', 'assignments'));
    }
}
