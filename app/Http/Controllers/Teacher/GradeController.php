<?php

namespace App\Http\Controllers\Teacher;

use App\Models\User;
use App\Models\CourseClass;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GradeController extends Controller
{
    /**
     * Display a listing of student grades.
     */
    public function index(Request $request)
    {
        if (!Auth::guard('teacher')->check()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk dosen.');
        }
        
        $teacher = Auth::guard('teacher')->user();
        
        // Get filter parameters
        $classId = $request->input('class_id');
        $studentId = $request->input('student_id');
        
        // Get classes taught by this teacher
        $classes = CourseClass::where('teacher_id', $teacher->id)
            ->with('course')
            ->orderBy('title')
            ->get();
        
        // Build query for students
        $studentsQuery = User::query()
            ->with(['enrollments' => function ($query) use ($teacher, $classId) {
                $query->whereHas('courseClass', function ($q) use ($teacher) {
                    $q->where('teacher_id', $teacher->id);
                });
                
                if ($classId) {
                    $query->where('course_class_id', $classId);
                }
                
                $query->with(['courseClass.course', 'courseClass.assignments']);
            }])
            ->whereHas('enrollments.courseClass', function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id);
            });
        
        if ($studentId) {
            $studentsQuery->where('id', $studentId);
        }
        
        $students = $studentsQuery->paginate(20);
        
        // Calculate statistics for each student
        $students->getCollection()->transform(function ($student) use ($teacher) {
            $enrollments = $student->enrollments;
            
            $totalAssignments = 0;
            $completedAssignments = 0;
            $totalScore = 0;
            $totalMaxScore = 0;
            
            foreach ($enrollments as $enrollment) {
                $assignments = $enrollment->courseClass->assignments;
                $totalAssignments += $assignments->count();
                
                foreach ($assignments as $assignment) {
                    $submission = AssignmentSubmission::where('assignment_id', $assignment->id)
                        ->where('student_id', $student->id)
                        ->where('status', AssignmentSubmission::STATUS_GRADED)
                        ->first();
                    
                    if ($submission) {
                        $completedAssignments++;
                        $totalScore += $submission->score ?? 0;
                        $totalMaxScore += $assignment->max_score ?? 100;
                    }
                }
            }
            
            $student->total_classes = $enrollments->count();
            $student->total_assignments = $totalAssignments;
            $student->completed_assignments = $completedAssignments;
            $student->pending_assignments = $totalAssignments - $completedAssignments;
            $student->average_score = $totalMaxScore > 0 ? round(($totalScore / $totalMaxScore) * 100, 2) : 0;
            $student->completion_rate = $totalAssignments > 0 ? round(($completedAssignments / $totalAssignments) * 100, 2) : 0;
            
            return $student;
        });
        
        // Get all students enrolled in teacher's classes for filter
        $allStudents = User::whereHas('enrollments.courseClass', function ($q) use ($teacher) {
            $q->where('teacher_id', $teacher->id);
        })
        ->orderBy('name')
        ->get(['id', 'name', 'nim']);
        
        return view('teacher.grades.index', compact(
            'students',
            'classes',
            'allStudents',
            'classId',
            'studentId'
        ));
    }
    
    /**
     * Show detailed grades for a specific student.
     */
    public function show($id)
    {
        if (!Auth::guard('teacher')->check()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk dosen.');
        }
        
        $teacher = Auth::guard('teacher')->user();
        
        $student = User::with(['enrollments' => function ($query) use ($teacher) {
            $query->whereHas('courseClass', function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id);
            })
            ->with(['courseClass.course', 'courseClass.teacher', 'courseClass.assignments']);
        }])
        ->findOrFail($id);
        
        $coursesData = [];
        
        foreach ($student->enrollments as $enrollment) {
            $courseClass = $enrollment->courseClass;
            $assignments = $courseClass->assignments;
            
            $totalAssignments = $assignments->count();
            $completedAssignments = 0;
            $totalScore = 0;
            $totalMaxScore = 0;
            $assignmentsData = [];
            
            foreach ($assignments as $assignment) {
                $submission = AssignmentSubmission::where('assignment_id', $assignment->id)
                    ->where('student_id', $student->id)
                    ->first();
                
                $status = 'Belum Dikerjakan';
                $score = null;
                $percentage = null;
                $gradedAt = null;
                
                if ($submission) {
                    if ($submission->status === AssignmentSubmission::STATUS_GRADED) {
                        $status = 'Sudah Dinilai';
                        $score = $submission->score;
                        $percentage = $assignment->max_score > 0 ? round(($score / $assignment->max_score) * 100, 2) : 0;
                        $gradedAt = $submission->updated_at;
                        $completedAssignments++;
                        $totalScore += $score;
                        $totalMaxScore += $assignment->max_score;
                    } else {
                        $status = 'Menunggu Penilaian';
                    }
                }
                
                $assignmentsData[] = [
                    'title' => $assignment->title,
                    'question_type' => $assignment->question_type,
                    'max_score' => $assignment->max_score,
                    'status' => $status,
                    'score' => $score,
                    'percentage' => $percentage,
                    'graded_at' => $gradedAt,
                    'due_date' => $assignment->due_date,
                ];
            }
            
            $averageScore = $totalMaxScore > 0 ? round(($totalScore / $totalMaxScore) * 100, 2) : 0;
            $completionRate = $totalAssignments > 0 ? round(($completedAssignments / $totalAssignments) * 100, 2) : 0;
            
            $coursesData[] = [
                'course' => $courseClass->course,
                'class' => $courseClass,
                'enrolled_at' => $enrollment->created_at,
                'total_assignments' => $totalAssignments,
                'completed_assignments' => $completedAssignments,
                'pending_assignments' => $totalAssignments - $completedAssignments,
                'average_score' => $averageScore,
                'completion_rate' => $completionRate,
                'assignments' => $assignmentsData,
            ];
        }
        
        return view('teacher.grades.show', compact('student', 'coursesData'));
    }
}
