<?php

namespace App\Http\Controllers\Student;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\AssignmentSubmission;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;

class GradeController extends Controller
{
    /**
     * Display a listing of grades.
     */
    public function index()
    {
        $studentId = Auth::id();
        
        // Get graded submissions for the student
        $submissions = AssignmentSubmission::where('student_id', $studentId)
            ->where('status', AssignmentSubmission::STATUS_GRADED)
            ->whereNotNull('score')
            ->with(['assignment.courseClass.course'])
            ->orderBy('updated_at', 'desc')
            ->get();

        // Transform submissions to grades array
        $grades = $submissions->map(function ($submission) {
            $assignment = $submission->assignment;
            $courseClass = $assignment->courseClass;
            $course = $courseClass->course;
            
            $percentage = $assignment->max_score > 0 
                ? ($submission->score / $assignment->max_score) * 100 
                : 0;
            
            // Calculate grade based on percentage
            if ($percentage >= 85) {
                $grade = 'A';
            } elseif ($percentage >= 80) {
                $grade = 'A-';
            } elseif ($percentage >= 75) {
                $grade = 'B+';
            } elseif ($percentage >= 70) {
                $grade = 'B';
            } elseif ($percentage >= 65) {
                $grade = 'B-';
            } elseif ($percentage >= 60) {
                $grade = 'C+';
            } elseif ($percentage >= 55) {
                $grade = 'C';
            } elseif ($percentage >= 50) {
                $grade = 'D';
            } else {
                $grade = 'E';
            }
            
            return [
                'id' => $submission->id,
                'course_id' => $course->id,
                'course' => $course->title,
                'course_code' => $course->slug ?? '-',
                'assignment' => $assignment->title,
                'date' => $submission->updated_at->format('Y-m-d'),
                'score' => $submission->score,
                'max_score' => $assignment->max_score,
                'percentage' => round($percentage, 0),
                'grade' => $grade,
                'feedback' => $submission->feedback ?? 'Tidak ada feedback',
            ];
        });

        // Calculate statistics
        $totalAssignments = $grades->count();
        $averageScore = $totalAssignments > 0 ? $grades->avg('percentage') : 0;
        
        // Get all enrolled courses for filter dropdown
        $courses = Enrollment::where('student_id', $studentId)
            ->where('is_active', true)
            ->with('courseClass.course')
            ->get()
            ->map(function ($enrollment) {
                $course = $enrollment->courseClass->course;
                return [
                    'id' => $course->id,
                    'name' => $course->title,
                    'code' => $course->slug ?? '-',
                ];
            })
            ->unique('id')
            ->sortBy('name')
            ->values();
        
        // Determine performance status
        if ($averageScore >= 85) {
            $performance = 'Baik';
            $performanceClass = 'success';
        } elseif ($averageScore >= 70) {
            $performance = 'Cukup';
            $performanceClass = 'warning';
        } else {
            $performance = 'Perlu Ditingkatkan';
            $performanceClass = 'danger';
        }

        return view('students.grades.index', compact('grades', 'totalAssignments', 'averageScore', 'performance', 'performanceClass', 'courses'));
    }

    /**
     * Display the specified grade detail.
     */
    public function show($id)
    {
        $studentId = Auth::id();
        
        $submission = AssignmentSubmission::where('id', $id)
            ->where('student_id', $studentId)
            ->where('status', AssignmentSubmission::STATUS_GRADED)
            ->with(['assignment.courseClass.course'])
            ->firstOrFail();
        
        $assignment = $submission->assignment;
        $courseClass = $assignment->courseClass;
        $course = $courseClass->course;
        
        $percentage = $assignment->max_score > 0 
            ? ($submission->score / $assignment->max_score) * 100 
            : 0;
        
        // Calculate grade based on percentage
        if ($percentage >= 85) {
            $grade_letter = 'A';
        } elseif ($percentage >= 80) {
            $grade_letter = 'A-';
        } elseif ($percentage >= 75) {
            $grade_letter = 'B+';
        } elseif ($percentage >= 70) {
            $grade_letter = 'B';
        } elseif ($percentage >= 65) {
            $grade_letter = 'B-';
        } elseif ($percentage >= 60) {
            $grade_letter = 'C+';
        } elseif ($percentage >= 55) {
            $grade_letter = 'C';
        } elseif ($percentage >= 50) {
            $grade_letter = 'D';
        } else {
            $grade_letter = 'E';
        }
        
        // Map assignment question type to display type
        $typeMapping = [
            'ASSIGNMENT' => 'assignment',
            'QUIZ' => 'quiz',
            'EXAM' => 'exam',
        ];
        
        $grade = [
            'id' => $submission->id,
            'course' => $course->title,
            'course_code' => $course->slug ?? '-',
            'assignment' => $assignment->title,
            'type' => $typeMapping[$assignment->question_type] ?? 'assignment',
            'date' => $submission->updated_at->format('Y-m-d'),
            'score' => $submission->score,
            'max_score' => $assignment->max_score,
            'percentage' => round($percentage, 0),
            'grade' => $grade_letter,
            'feedback' => $submission->feedback ?? 'Tidak ada feedback',
            'submitted_at' => $submission->submitted_at->format('Y-m-d H:i:s'),
            'graded_at' => $submission->updated_at->format('Y-m-d H:i:s'),
        ];

        return view('students.grades.show', compact('grade'));
    }
}
