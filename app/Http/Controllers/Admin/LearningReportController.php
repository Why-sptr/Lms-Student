<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Assignment;
use App\Models\CourseClass;
use Illuminate\Http\Request;
use App\Models\AssignmentSubmission;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class LearningReportController extends Controller
{
    /**
     * Display learning reports overview
     */
    public function index(Request $request)
    {
        // Get filter parameters
        $courseId = $request->input('course_id');
        $classId = $request->input('class_id');
        $studentId = $request->input('student_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Get all courses for filter
        $courses = Course::orderBy('title')->get();
        
        // Get classes based on selected course
        $classes = CourseClass::when($courseId, function ($query) use ($courseId) {
            return $query->where('course_id', $courseId);
        })->with('course', 'teacher')->orderBy('title')->get();

        // Get students with enrollments
        $studentsQuery = User::query()
            ->with(['enrollments.courseClass.course'])
            ->withCount('enrollments')
            ->having('enrollments_count', '>', 0);

        if ($studentId) {
            $studentsQuery->where('id', $studentId);
        }

        $students = $studentsQuery->paginate(20);

        // Calculate statistics for each student
        $students->getCollection()->transform(function ($student) use ($courseId, $classId, $startDate, $endDate) {
            $enrollmentsQuery = $student->enrollments()
                ->with(['courseClass.course', 'courseClass.assignments']);

            if ($courseId) {
                $enrollmentsQuery->whereHas('courseClass', function ($query) use ($courseId) {
                    $query->where('course_id', $courseId);
                });
            }

            if ($classId) {
                $enrollmentsQuery->where('course_class_id', $classId);
            }

            $enrollments = $enrollmentsQuery->get();

            // Calculate total assignments and submissions
            $totalAssignments = 0;
            $completedAssignments = 0;
            $totalScore = 0;
            $totalMaxScore = 0;

            foreach ($enrollments as $enrollment) {
                $assignments = $enrollment->courseClass->assignments;
                
                if ($startDate) {
                    $assignments = $assignments->where('created_at', '>=', $startDate);
                }
                if ($endDate) {
                    $assignments = $assignments->where('created_at', '<=', $endDate);
                }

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

            $student->total_courses = $enrollments->count();
            $student->total_assignments = $totalAssignments;
            $student->completed_assignments = $completedAssignments;
            $student->pending_assignments = $totalAssignments - $completedAssignments;
            $student->average_score = $totalMaxScore > 0 ? round(($totalScore / $totalMaxScore) * 100, 2) : 0;
            $student->completion_rate = $totalAssignments > 0 ? round(($completedAssignments / $totalAssignments) * 100, 2) : 0;

            return $student;
        });

        // Get all students for filter dropdown
        $allStudents = User::whereHas('enrollments')
            ->orderBy('name')
            ->get(['id', 'name', 'nim']);

        return view('admins.learning-reports.index', compact(
            'students',
            'courses',
            'classes',
            'allStudents',
            'courseId',
            'classId',
            'studentId',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Show detailed report for a specific student
     */
    public function show($id)
    {
        $student = User::with(['enrollments.courseClass.course', 'enrollments.courseClass.teacher'])
            ->findOrFail($id);

        // Get all enrollments with details
        $enrollments = $student->enrollments()
            ->with(['courseClass.course', 'courseClass.assignments'])
            ->get();

        $coursesData = [];

        foreach ($enrollments as $enrollment) {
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
                        $gradedAt = $submission->graded_at;
                        $completedAssignments++;
                        $totalScore += $score;
                        $totalMaxScore += $assignment->max_score;
                    } else {
                        $status = 'Menunggu Penilaian';
                    }
                }

                $assignmentsData[] = [
                    'title' => $assignment->title,
                    'type' => $assignment->type,
                    'max_score' => $assignment->max_score,
                    'status' => $status,
                    'score' => $score,
                    'percentage' => $percentage,
                    'graded_at' => $gradedAt,
                    'deadline' => $assignment->deadline,
                ];
            }

            $averageScore = $totalMaxScore > 0 ? round(($totalScore / $totalMaxScore) * 100, 2) : 0;
            $completionRate = $totalAssignments > 0 ? round(($completedAssignments / $totalAssignments) * 100, 2) : 0;

            $coursesData[] = [
                'course' => $courseClass->course,
                'class' => $courseClass,
                'teacher' => $courseClass->teacher,
                'enrolled_at' => $enrollment->created_at,
                'total_assignments' => $totalAssignments,
                'completed_assignments' => $completedAssignments,
                'pending_assignments' => $totalAssignments - $completedAssignments,
                'average_score' => $averageScore,
                'completion_rate' => $completionRate,
                'assignments' => $assignmentsData,
            ];
        }

        return view('admins.learning-reports.show', compact('student', 'coursesData'));
    }

    /**
     * Export report to PDF or Excel
     */
    public function export(Request $request)
    {
        // TODO: Implement export functionality
        return back()->with('info', 'Fitur export akan segera hadir');
    }
}
