<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Enrollment;
use App\Models\AssignmentSubmission;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Display the specified student details.
     */
    public function show($enrollmentId)
    {
        if (!Auth::guard('teacher')->check()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk dosen.');
        }
        
        $teacher = Auth::guard('teacher')->user();
        
        // Get enrollment with relationships
        $enrollment = Enrollment::with([
            'student',
            'courseClass.course',
            'courseClass.assignments.submissions' => function ($q) use ($enrollmentId) {
                $q->where('student_id', function ($subQ) use ($enrollmentId) {
                    $subQ->select('student_id')
                        ->from('enrollments')
                        ->where('id', $enrollmentId);
                });
            }
        ])
        ->whereHas('courseClass', function ($q) use ($teacher) {
            $q->where('teacher_id', $teacher->id);
        })
        ->findOrFail($enrollmentId);
        
        $student = $enrollment->student;
        $courseClass = $enrollment->courseClass;
        
        // Get all assignments for this class with student's submissions
        $assignments = $courseClass->assignments->map(function ($assignment) use ($student) {
            $submission = $assignment->submissions->where('student_id', $student->id)->first();
            
            return [
                'title' => $assignment->title,
                'type' => $assignment->type,
                'due_date' => $assignment->due_date ? \Carbon\Carbon::parse($assignment->due_date)->format('d M Y') : '-',
                'max_score' => $assignment->max_score,
                'score' => $submission ? $submission->score : null,
                'status' => $submission ? $submission->status : 'not_submitted',
                'submitted_at' => $submission && $submission->submitted_at ? \Carbon\Carbon::parse($submission->submitted_at)->format('d M Y H:i') : '-',
            ];
        });
        
        // Calculate statistics
        $totalAssignments = $courseClass->assignments->count();
        $submittedAssignments = AssignmentSubmission::where('student_id', $student->id)
            ->whereHas('assignment', function ($q) use ($courseClass) {
                $q->where('course_class_id', $courseClass->id);
            })
            ->whereNotNull('submitted_at')
            ->count();
        
        $gradedAssignments = AssignmentSubmission::where('student_id', $student->id)
            ->whereHas('assignment', function ($q) use ($courseClass) {
                $q->where('course_class_id', $courseClass->id);
            })
            ->where('status', AssignmentSubmission::STATUS_GRADED)
            ->count();
        
        $avgGrade = AssignmentSubmission::where('student_id', $student->id)
            ->whereHas('assignment', function ($q) use ($courseClass) {
                $q->where('course_class_id', $courseClass->id);
            })
            ->where('status', AssignmentSubmission::STATUS_GRADED)
            ->join('assignments', 'assignment_submissions.assignment_id', '=', 'assignments.id')
            ->selectRaw('ROUND(AVG((assignment_submissions.score / assignments.max_score) * 100), 2) as average')
            ->value('average') ?? 0;
        
        $studentData = [
            'id' => $student->id,
            'nim' => $student->nim,
            'name' => $student->name,
            'email' => $student->email,
            'enrolled_at' => $enrollment->created_at->format('d M Y'),
        ];
        
        $stats = [
            'total_assignments' => $totalAssignments,
            'submitted_assignments' => $submittedAssignments,
            'graded_assignments' => $gradedAssignments,
            'average_grade' => round($avgGrade),
        ];
        
        return view('teacher.students.show', compact('studentData', 'courseClass', 'assignments', 'stats'));
    }
}
