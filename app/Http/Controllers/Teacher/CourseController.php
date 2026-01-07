<?php

namespace App\Http\Controllers\Teacher;

use App\Models\CourseClass;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * Display a listing of teacher course classes.
     */
    public function index()
    {
        if (!Auth::guard('teacher')->check()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk dosen.');
        }
        
        $teacher = Auth::guard('teacher')->user();
        
        // Get course classes taught by this teacher
        $courseClasses = CourseClass::where('teacher_id', $teacher->id)
            ->with(['course', 'enrollments'])
            ->withCount('enrollments')
            ->get()
            ->map(function ($class) {
                return [
                    'id' => $class->id,
                    'title' => $class->title,
                    'course_title' => $class->course->title,
                    'course_slug' => $class->course->slug,
                    'description' => $class->description,
                    'start_date' => $class->start_date,
                    'end_date' => $class->end_date,
                    'students_count' => $class->enrollments_count,
                    'max_students' => $class->max_student ?? 50,
                    'status' => $class->status,
                ];
            });

        return view('teacher.courses.index', compact('courseClasses'));
    }

    /**
     * Display the specified course class.
     */
    public function show($id)
    {
        if (!Auth::guard('teacher')->check()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk dosen.');
        }
        
        $teacher = Auth::guard('teacher')->user();
        
        // Get course class with relationships
        $courseClass = CourseClass::where('id', $id)
            ->where('teacher_id', $teacher->id)
            ->with([
                'course',
                'enrollments.student',
                'modules',
                'assignments.submissions.student'
            ])
            ->withCount(['enrollments', 'modules', 'assignments'])
            ->firstOrFail();
        
        // Get materials/modules
        $materials = $courseClass->modules->map(function ($module) {
            return [
                'id' => $module->id,
                'title' => $module->title,
                'type' => $module->content_type ?? 'Document',
                'uploaded_at' => $module->created_at->diffForHumans(),
            ];
        });
        
        // Get assignments
        $assignments = $courseClass->assignments->map(function ($assignment) use ($courseClass) {
            $totalSubmissions = $assignment->submissions->where('status', '!=', null)->count();
            
            return [
                'id' => $assignment->id,
                'title' => $assignment->title,
                'description' => $assignment->description,
                'deadline' => $assignment->deadline ? \Carbon\Carbon::parse($assignment->deadline)->format('d M Y') : '-',
                'submissions' => $totalSubmissions,
                'status' => $assignment->deadline && \Carbon\Carbon::parse($assignment->deadline)->isPast() ? 'closed' : 'active',
                'type' => $assignment->type,
            ];
        });
        
        // Get students
        $students = $courseClass->enrollments->map(function ($enrollment) use ($courseClass) {
            $student = $enrollment->student;
            $totalAssignments = $courseClass->assignments_count;
            $completedAssignments = \App\Models\AssignmentSubmission::where('student_id', $student->id)
                ->whereHas('assignment', function ($q) use ($courseClass) {
                    $q->where('course_class_id', $courseClass->id);
                })
                ->where('status', \App\Models\AssignmentSubmission::STATUS_GRADED)
                ->count();
            
            // Calculate average grade
            $avgGrade = \App\Models\AssignmentSubmission::where('student_id', $student->id)
                ->whereHas('assignment', function ($q) use ($courseClass) {
                    $q->where('course_class_id', $courseClass->id);
                })
                ->where('status', \App\Models\AssignmentSubmission::STATUS_GRADED)
                ->join('assignments', 'assignment_submissions.assignment_id', '=', 'assignments.id')
                ->selectRaw('ROUND(AVG((assignment_submissions.score / assignments.max_score) * 100), 2) as average')
                ->value('average') ?? 0;
            
            return [
                'nim' => $student->nim,
                'name' => $student->name,
                'email' => $student->email,
                'attendance' => 0, // TODO: Implement attendance tracking
                'completed_assignments' => $completedAssignments,
                'final_grade' => round($avgGrade),
            ];
        });
        
        // Calculate grade statistics
        $allGrades = $students->pluck('final_grade')->filter(fn($g) => $g > 0);
        $gradeStats = [
            'average' => $allGrades->count() > 0 ? round($allGrades->average(), 1) : 0,
            'highest' => $allGrades->count() > 0 ? $allGrades->max() : 0,
            'lowest' => $allGrades->count() > 0 ? $allGrades->min() : 0,
            'passed' => $allGrades->count() > 0 ? round(($allGrades->filter(fn($g) => $g >= 60)->count() / $allGrades->count()) * 100) : 0,
        ];
        
        // Calculate grade distribution
        $gradeDistribution = [
            ['grade' => 'A', 'count' => $allGrades->filter(fn($g) => $g >= 85)->count(), 'color' => 'success'],
            ['grade' => 'B', 'count' => $allGrades->filter(fn($g) => $g >= 70 && $g < 85)->count(), 'color' => 'primary'],
            ['grade' => 'C', 'count' => $allGrades->filter(fn($g) => $g >= 60 && $g < 70)->count(), 'color' => 'warning'],
            ['grade' => 'D', 'count' => $allGrades->filter(fn($g) => $g >= 50 && $g < 60)->count(), 'color' => 'danger'],
            ['grade' => 'E', 'count' => $allGrades->filter(fn($g) => $g < 50 && $g > 0)->count(), 'color' => 'dark'],
        ];
        
        foreach ($gradeDistribution as &$grade) {
            $grade['percentage'] = $allGrades->count() > 0 ? round(($grade['count'] / $allGrades->count()) * 100) : 0;
        }
        
        $classData = [
            'id' => $courseClass->id,
            'title' => $courseClass->title,
            'course_title' => $courseClass->course->title,
            'course_slug' => $courseClass->course->slug,
            'description' => $courseClass->description,
            'start_date' => $courseClass->start_date,
            'end_date' => $courseClass->end_date,
            'students_count' => $courseClass->enrollments_count,
            'max_students' => $courseClass->max_student ?? 50,
            'materials_count' => $courseClass->modules_count,
            'assignments_count' => $courseClass->assignments_count,
            'status' => $courseClass->status,
        ];

        return view('teacher.courses.show', compact('classData', 'materials', 'assignments', 'students', 'gradeStats', 'gradeDistribution'));
    }
}
