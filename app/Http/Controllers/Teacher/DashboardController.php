<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\CourseClass;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the teacher dashboard.
     */
    public function index()
    {
        $teacherGuard = Auth::guard('teacher');

        if (!$teacherGuard->check()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk dosen.');
        }
        
        $teacher = $teacherGuard->user();
        
        // Get teacher's classes with student count
        $classes = CourseClass::where('teacher_id', $teacher->id)
            ->with(['course', 'enrollments'])
            ->withCount('enrollments')
            ->get();
        
        // Calculate statistics
        $totalClasses = $classes->count();
        $totalStudents = $classes->sum('enrollments_count');
        
        // Get all assignments from teacher's classes
        $assignmentIds = Assignment::whereIn('course_class_id', $classes->pluck('id'))
            ->pluck('id');
        
        // Count pending submissions (not graded yet)
        $pendingSubmissions = AssignmentSubmission::whereIn('assignment_id', $assignmentIds)
            ->whereIn('status', [AssignmentSubmission::STATUS_SUBMITTED, AssignmentSubmission::STATUS_LATE])
            ->count();
        
        // Count total assignments
        $totalAssignments = Assignment::whereIn('course_class_id', $classes->pluck('id'))
            ->count();
        
        // Statistics
        $stats = [
            'total_classes' => $totalClasses,
            'total_students' => $totalStudents,
            'pending_submissions' => $pendingSubmissions,
            'total_assignments' => $totalAssignments,
        ];
        
        // Recent submissions (last 10)
        $recentSubmissions = AssignmentSubmission::whereIn('assignment_id', $assignmentIds)
            ->with(['student', 'assignment.courseClass'])
            ->orderBy('submitted_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($submission) {
                return [
                    'student_name' => $submission->student->name ?? '-',
                    'student_nim' => $submission->student->nim ?? '-',
                    'assignment_title' => $submission->assignment->title ?? '-',
                    'class_title' => $submission->assignment->courseClass->title ?? '-',
                    'submitted_at' => $submission->submitted_at,
                    'status' => $submission->status,
                    'score' => $submission->score,
                ];
            });
        
        // Class statistics
        $classesData = $classes->map(function ($class) {
            $assignments = Assignment::where('course_class_id', $class->id)->get();
            $totalAssignments = $assignments->count();
            
            $submissionsCount = AssignmentSubmission::whereIn('assignment_id', $assignments->pluck('id'))
                ->where('status', AssignmentSubmission::STATUS_GRADED)
                ->count();
            
            $pendingCount = AssignmentSubmission::whereIn('assignment_id', $assignments->pluck('id'))
                ->whereIn('status', [AssignmentSubmission::STATUS_SUBMITTED, AssignmentSubmission::STATUS_LATE])
                ->count();
            
            return [
                'id' => $class->id,
                'title' => $class->title,
                'course_title' => $class->course->title ?? '-',
                'course_code' => $class->course->code ?? '-',
                'students_count' => $class->enrollments_count,
                'total_assignments' => $totalAssignments,
                'graded_submissions' => $submissionsCount,
                'pending_submissions' => $pendingCount,
            ];
        });
        
        return view('teacher.dashboard', compact('teacher', 'stats', 'classesData', 'recentSubmissions'));
    }
}
