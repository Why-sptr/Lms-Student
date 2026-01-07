<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\AssignmentSubmission;
use App\Models\Assignment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $studentId = Auth::id();
        $currentUser = Auth::user();
        
        // Get active enrollments
        $enrollments = Enrollment::where('student_id', $studentId)
            ->where('is_active', true)
            ->with(['courseClass.course', 'courseClass.assignments'])
            ->get();
        
        // Count active courses
        $totalCourses = $enrollments->count();
        
        // Get course IDs from enrollments
        $courseClassIds = $enrollments->pluck('courseClass.id');
        
        // Get all assignments for enrolled courses
        $assignments = Assignment::whereIn('course_class_id', $courseClassIds)->get();
        $assignmentIds = $assignments->pluck('id');
        
        // Get submissions
        $submissions = AssignmentSubmission::where('student_id', $studentId)
            ->whereIn('assignment_id', $assignmentIds)
            ->get();
        
        // Count pending assignments (not submitted yet)
        $submittedAssignmentIds = $submissions->pluck('assignment_id');
        $pendingAssignments = $assignments->whereNotIn('id', $submittedAssignmentIds)->count();
        
        // Calculate average score from graded submissions
        $gradedSubmissions = $submissions->where('status', AssignmentSubmission::STATUS_GRADED)
            ->whereNotNull('score');
        
        $averageScore = 0;
        if ($gradedSubmissions->count() > 0) {
            $totalScore = 0;
            $totalMaxScore = 0;
            
            foreach ($gradedSubmissions as $submission) {
                $assignment = $assignments->find($submission->assignment_id);
                if ($assignment && $assignment->max_score > 0) {
                    $totalScore += $submission->score;
                    $totalMaxScore += $assignment->max_score;
                }
            }
            
            if ($totalMaxScore > 0) {
                $averageScore = round(($totalScore / $totalMaxScore) * 100, 1);
            }
        }
        
        // Course progress data
        $courseProgress = $enrollments->map(function ($enrollment) use ($studentId, $submissions) {
            $course = $enrollment->courseClass->course;
            $courseClass = $enrollment->courseClass;
            
            // Get all assignments for this course
            $courseAssignments = $courseClass->assignments;
            $totalAssignments = $courseAssignments->count();
            
            if ($totalAssignments == 0) {
                $progress = 0;
            } else {
                // Count completed assignments
                $completedCount = $submissions
                    ->whereIn('assignment_id', $courseAssignments->pluck('id'))
                    ->count();
                
                $progress = round(($completedCount / $totalAssignments) * 100);
            }
            
            return [
                'id' => $course->id,
                'title' => $course->title,
                'slug' => $course->slug,
                'progress' => $progress,
            ];
        })->sortByDesc('progress')->take(5);
        
        // Recent grades (latest 5 graded submissions)
        $recentGrades = AssignmentSubmission::where('student_id', $studentId)
            ->where('status', AssignmentSubmission::STATUS_GRADED)
            ->whereNotNull('score')
            ->with(['assignment.courseClass.course'])
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get()
            ->map(function ($submission) {
                $assignment = $submission->assignment;
                $course = $assignment->courseClass->course;
                
                $percentage = $assignment->max_score > 0 
                    ? round(($submission->score / $assignment->max_score) * 100)
                    : 0;
                
                return [
                    'id' => $submission->id,
                    'assignment_title' => $assignment->title,
                    'course_title' => $course->title,
                    'score' => $submission->score,
                    'max_score' => $assignment->max_score,
                    'percentage' => $percentage,
                ];
            });
        
        // Count certificates (assuming student has certificates)
        $totalCertificates = $enrollments->whereNotNull('certificate_id')->count();
        
        return view('students.dashboard', compact(
            'currentUser',
            'totalCourses',
            'averageScore',
            'pendingAssignments',
            'courseProgress',
            'recentGrades',
            'totalCertificates'
        ));
    }
}
